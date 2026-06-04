<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TrainingController extends Controller
{
    public function index()
    {
        return view('training', [
            'datasetStats' => $this->getDatasetStats(),
            'trainingStatus' => $this->readTrainingStatus(),
        ]);
    }

    public function start(Request $request)
    {
        $currentStatus = $this->readTrainingStatus();
        if (in_array($currentStatus['state'] ?? 'idle', ['queued', 'running'], true)) {
            return back()->withErrors([
                'training' => 'Training masih berjalan. Tunggu sampai selesai sebelum memulai training baru.',
            ]);
        }

        $validated = $request->validate([
            'epochs' => ['required', 'integer', 'min:1', 'max:1000'],
            'batch_size' => ['required', 'integer', 'min:1', 'max:256'],
            'learning_rate' => ['required', 'numeric', 'min:0.00001', 'max:0.1'],
            'model_size' => ['required', 'in:nano,small,medium,large'],
        ]);

        $datasetStats = $this->getDatasetStats();
        if ($datasetStats['train_images'] === 0 || $datasetStats['train_labels'] === 0) {
            return back()->withErrors([
                'training' => 'Dataset training belum siap. Pastikan folder train berisi gambar dan label.',
            ])->withInput();
        }

        $scriptPath = base_path('yolo-server/train.py');
        $workingDirectory = base_path('yolo-server');
        $trainingDirectory = base_path('yolo-server/training');
        $logsDirectory = $trainingDirectory . DIRECTORY_SEPARATOR . 'logs';
        $statusPath = $trainingDirectory . DIRECTORY_SEPARATOR . 'status.json';
        $logPath = $logsDirectory . DIRECTORY_SEPARATOR . 'train.log';
        $pythonBinary = (string) env('PYTHON_BINARY', 'python');

        if (!File::exists($scriptPath)) {
            return back()->withErrors([
                'training' => 'Script training tidak ditemukan: ' . $scriptPath,
            ])->withInput();
        }

        File::ensureDirectoryExists($logsDirectory);
        File::put($statusPath, json_encode([
            'state' => 'queued',
            'message' => 'Training sedang dimasukkan ke antrean.',
            'started_at' => now()->toIso8601String(),
            'total_epochs' => (int) $validated['epochs'],
            'current_epoch' => 0,
            'progress' => 0,
            'output_dir' => null,
            'log_path' => $logPath,
            'dataset' => $datasetStats,
            'config' => [
                'epochs' => (int) $validated['epochs'],
                'batch_size' => (int) $validated['batch_size'],
                'learning_rate' => (float) $validated['learning_rate'],
                'model_size' => $validated['model_size'],
            ],
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        $args = [
            '--epochs=' . (int) $validated['epochs'],
            '--batch=' . (int) $validated['batch_size'],
            '--learning-rate=' . (float) $validated['learning_rate'],
            '--model-size=' . $validated['model_size'],
            '--status-path=' . $statusPath,
        ];

        $processStarted = $this->startBackgroundProcess(
            $pythonBinary,
            $scriptPath,
            $workingDirectory,
            $logPath,
            $args
        );

        if (!$processStarted) {
            return back()->withErrors([
                'training' => 'Gagal menjalankan proses training di background.',
            ])->withInput();
        }

        return back()->with('msg', 'Training dimulai di background. Status akan diperbarui otomatis.');
    }

    public function status()
    {
        return response()->json($this->readTrainingStatus());
    }

    public function stop(Request $request)
    {
        $currentStatus = $this->readTrainingStatus();
        if (!in_array($currentStatus['state'] ?? 'idle', ['queued', 'running'], true)) {
            return response()->json(['success' => false, 'message' => 'Tidak ada training yang sedang berjalan.']);
        }

        // Kill the Python process
        $this->killTrainingProcess();

        // Update status to stopped
        $statusPath = base_path('yolo-server/training/status.json');
        $updatedStatus = array_merge($currentStatus, [
            'state' => 'stopped',
            'message' => 'Training dihentikan oleh pengguna.',
            'finished_at' => now()->toIso8601String(),
        ]);
        File::put($statusPath, json_encode($updatedStatus, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return response()->json(['success' => true, 'message' => 'Training berhasil dihentikan.']);
    }

    private function getDatasetStats(): array
    {
        return [
            'train_images' => $this->countFiles(base_path('yolo-server/dataset/images/train'), ['jpg', 'jpeg', 'png', 'bmp', 'webp']),
            'val_images' => $this->countFiles(base_path('yolo-server/dataset/images/val'), ['jpg', 'jpeg', 'png', 'bmp', 'webp']) + $this->countFiles(base_path('yolo-server/dataset/images/valid'), ['jpg', 'jpeg', 'png', 'bmp', 'webp']),
            'train_labels' => $this->countFiles(base_path('yolo-server/dataset/labels/train'), ['txt']),
            'val_labels' => $this->countFiles(base_path('yolo-server/dataset/labels/val'), ['txt']) + $this->countFiles(base_path('yolo-server/dataset/labels/valid'), ['txt']),
        ];
    }

    private function countFiles(string $directory, array $extensions): int
    {
        if (!File::isDirectory($directory)) {
            return 0;
        }

        $extensions = array_map('strtolower', $extensions);
        $count = 0;

        foreach (File::allFiles($directory) as $file) {
            if (in_array(strtolower($file->getExtension()), $extensions, true)) {
                $count++;
            }
        }

        return $count;
    }

    private function readTrainingStatus(): array
    {
        $statusPath = base_path('yolo-server/training/status.json');
        $defaultStatus = [
            'state' => 'idle',
            'message' => 'Belum ada training yang berjalan.',
            'total_epochs' => 0,
            'current_epoch' => 0,
            'progress' => 0,
            'output_dir' => null,
            'log_path' => base_path('yolo-server/training/logs/train.log'),
        ];

        if (!File::exists($statusPath)) {
            return $defaultStatus;
        }

        $decoded = json_decode((string) File::get($statusPath), true);
        if (!is_array($decoded)) {
            return $defaultStatus;
        }

        $status = array_merge($defaultStatus, $decoded);
        $status['dataset'] = $status['dataset'] ?? $this->getDatasetStats();

        $csvPath = null;
        if (!empty($status['output_dir'])) {
            $csvPath = $status['output_dir'] . DIRECTORY_SEPARATOR . 'results.csv';
        }

        if ($csvPath && File::exists($csvPath)) {
            $metrics = $this->readResultsCsv($csvPath, (int) ($status['total_epochs'] ?? 0));
            $status = array_merge($status, $metrics);
        }

        $logPath = $status['log_path'] ?? null;
        if ($logPath && File::exists($logPath)) {
            $status['log_tail'] = $this->tailFile($logPath, 20);
        } else {
            $status['log_tail'] = [];
        }

        return $status;
    }

    private function readResultsCsv(string $csvPath, int $totalEpochs): array
    {
        $handle = fopen($csvPath, 'r');
        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle) ?: [];
        $lastRow = null;

        while (($row = fgetcsv($handle)) !== false) {
            if ($row !== [null] && $row !== []) {
                $lastRow = $row;
            }
        }

        fclose($handle);

        if (!$headers || !$lastRow) {
            return [];
        }

        $headers = array_map(static fn ($value) => trim((string) $value), $headers);
        $row = [];
        foreach ($headers as $index => $header) {
            $row[$header] = $lastRow[$index] ?? null;
        }

        $epoch = isset($row['epoch']) ? ((int) $row['epoch'] + 1) : 0;
        $progress = $totalEpochs > 0 ? min(100, round(($epoch / $totalEpochs) * 100, 1)) : 0;

        $latestLoss = $row['train/box_loss'] ?? $row['train/loss'] ?? null;
        $latestMap50 = $row['metrics/mAP50(B)'] ?? $row['metrics/mAP50'] ?? $row['metrics/mAP50(B)'] ?? null;

        return [
            'current_epoch' => $epoch,
            'progress' => $progress,
            'latest_loss' => $latestLoss,
            'latest_map50' => $latestMap50,
        ];
    }

    private function tailFile(string $filePath, int $limit): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) File::get($filePath)) ?: [];

        $stripAnsi = static fn (string $line): string => preg_replace('/\x1b\[[0-9;]*[A-Za-z]/', '', $line) ?? $line;

        $lines = array_values(array_filter(array_map(static fn ($line) => trim($stripAnsi($line)), $lines), static fn ($line) => $line !== ''));

        return array_slice($lines, -$limit);
    }

    private function startBackgroundProcess(
        string $pythonBinary,
        string $scriptPath,
        string $workingDirectory,
        string $logPath,
        array $args
    ): bool {
        $quotedArgs = implode(' ', array_map([$this, 'quoteWindowsArgument'], $args));

        if (PHP_OS_FAMILY === 'Windows') {
            $command = sprintf(
                'start /B "" cmd /C "cd /d %s && %s %s %s > %s 2>&1"',
                $this->quoteWindowsArgument($workingDirectory),
                $this->quoteWindowsArgument($pythonBinary),
                $this->quoteWindowsArgument($scriptPath),
                $quotedArgs,
                $this->quoteWindowsArgument($logPath)
            );

            $handle = popen($command, 'r');
            if ($handle === false) {
                return false;
            }

            pclose($handle);

            return true;
        }

        $quotedArgs = implode(' ', array_map('escapeshellarg', $args));

        $command = sprintf(
            'nohup sh -c %s > /dev/null 2>&1 &',
            escapeshellarg(sprintf(
                'cd %s && %s %s %s > %s 2>&1',
                escapeshellarg($workingDirectory),
                escapeshellarg($pythonBinary),
                escapeshellarg($scriptPath),
                $quotedArgs,
                escapeshellarg($logPath)
            ))
        );

        shell_exec($command);

        return true;
    }

    private function killTrainingProcess(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            // Kill Python processes (assuming only training is running)
            exec('taskkill /IM python.exe /F 2>nul');
        } else {
            // On Linux/Mac, kill python processes
            exec('pkill -f python');
        }
    }

    /**
     * Quote a Windows command-line argument safely for cmd.exe.
     *
     * @param string $arg
     * @return string
     */
    private function quoteWindowsArgument(string $arg): string
    {
        // from Windows cmd quoting rules: escape double quotes and wrap with double quotes
        $arg = str_replace('"', '\\"', $arg);
        $arg = str_replace('%', '%%', $arg); // avoid environment variable expansion
        return '"' . $arg . '"';
    }
}
