import argparse
import json
from datetime import datetime
from pathlib import Path

import yaml
from ultralytics import YOLO


BASE_DIR = Path(__file__).resolve().parent
DATASET_DIR = BASE_DIR / "dataset"
TRAINING_DIR = BASE_DIR / "training"
STATUS_PATH = TRAINING_DIR / "status.json"
MODEL_MAP = {
    "nano": "yolov8n.pt",
    "small": "yolov8s.pt",
    "medium": "yolov8m.pt",
    "large": "yolov8l.pt",
}


def parse_args():
    parser = argparse.ArgumentParser(description="Run YOLO training for APD dataset")
    parser.add_argument("--epochs", type=int, default=50)
    parser.add_argument("--batch", type=int, default=8)
    parser.add_argument("--learning-rate", type=float, default=0.001)
    parser.add_argument("--model-size", choices=MODEL_MAP.keys(), default="nano")
    parser.add_argument("--status-path", default=str(STATUS_PATH))
    return parser.parse_args()


def count_files(directory: Path, suffixes):
    if not directory.exists():
        return 0
    return sum(1 for path in directory.rglob("*") if path.is_file() and path.suffix.lower() in suffixes)


def prepare_dataset_yaml() -> tuple[Path, dict]:
    train_dir = DATASET_DIR / "images" / "train"
    val_dir = DATASET_DIR / "images" / "val"
    valid_dir = DATASET_DIR / "images" / "valid"
    train_label_dir = DATASET_DIR / "labels" / "train"
    val_label_dir = DATASET_DIR / "labels" / "val"
    valid_label_dir = DATASET_DIR / "labels" / "valid"

    train_count = count_files(train_dir, {".jpg", ".jpeg", ".png", ".bmp", ".webp"})
    val_count = count_files(val_dir, {".jpg", ".jpeg", ".png", ".bmp", ".webp"})
    valid_count = count_files(valid_dir, {".jpg", ".jpeg", ".png", ".bmp", ".webp"})
    train_label_count = count_files(train_label_dir, {".txt"})
    val_label_count = count_files(val_label_dir, {".txt"})
    valid_label_count = count_files(valid_label_dir, {".txt"})

    if train_count == 0 or train_label_count == 0:
        raise RuntimeError("Folder dataset train belum berisi gambar dan label yang valid.")

    # Choose validation directory, accepting both val and legacy valid names
    validation_source = "images/val"
    if val_count == 0 and valid_count > 0:
        validation_source = "images/valid"
    elif val_count == 0 and valid_count == 0:
        validation_source = "images/train"

    config = {
        "path": str(DATASET_DIR),
        "train": "images/train",
        "val": validation_source,
        "nc": 6,
        # Keep this class index order aligned with labeling UI (class_id in .txt labels):
        # 0 person, 1 helm/helmet, 2 rompi/vest, 3 sepatu/boots, 4 earmuff, 5 masker/mask
        "names": ['orang', 'helm', 'rompi', 'sepatu', 'earmuff', 'masker'],
    }

    runtime_yaml = TRAINING_DIR / "runtime_data.yaml"
    TRAINING_DIR.mkdir(parents=True, exist_ok=True)
    runtime_yaml.write_text(yaml.safe_dump(config, sort_keys=False), encoding="utf-8")

    stats = {
        "train_images": train_count,
        "val_images": val_count + valid_count,
        "train_labels": train_label_count,
        "val_labels": val_label_count + valid_label_count,
        "validation_source": validation_source,
    }

    return runtime_yaml, stats


def write_status(path: Path, payload: dict):
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(json.dumps(payload, indent=2), encoding="utf-8")


def get_metrics_from_trainer(trainer):
    try:
        results = trainer.read_results_csv()
        if isinstance(results, dict) and results:
            # Get last metric values from results.csv
            any_key = next(iter(results.keys()))
            if not results.get(any_key):
                return None, None
            idx = len(results[any_key]) - 1
            train_loss = None
            map50 = None

            if "train/box_loss" in results and idx < len(results["train/box_loss"]):
                train_loss = results["train/box_loss"][idx]
            elif "train/loss" in results and idx < len(results["train/loss"]):
                train_loss = results["train/loss"][idx]

            for key in ["metrics/mAP50(B)", "metrics/mAP50", "metrics/mAP50(B)"]:
                if key in results and idx < len(results[key]):
                    map50 = results[key][idx]
                    break

            return train_loss, map50
    except Exception:
        pass

    return None, None


def main():
    args = parse_args()
    status_path = Path(args.status_path)
    runtime_yaml, dataset_stats = prepare_dataset_yaml()
    run_name = datetime.now().strftime("apd-train-%Y%m%d-%H%M%S")
    output_dir = TRAINING_DIR / "runs" / run_name
    model_file = MODEL_MAP[args.model_size]
    started_at = datetime.now().isoformat()

    write_status(status_path, {
        "state": "running",
        "message": "Training sedang berjalan.",
        "started_at": started_at,
        "total_epochs": args.epochs,
        "current_epoch": 0,
        "progress": 0,
        "output_dir": str(output_dir),
        "dataset": dataset_stats,
        "config": {
            "epochs": args.epochs,
            "batch_size": args.batch,
            "learning_rate": args.learning_rate,
            "model_size": args.model_size,
            "model_file": model_file,
        },
    })

    try:
        # Titik pemuatan model citra dasar YOLO untuk proses training.
        model = YOLO(model_file)

        # Provide a callback to update status.json each epoch for real-time UI updates.
        def on_fit_epoch_end(trainer):
            epoch = getattr(trainer, 'epoch', 0) + 1
            progress = round(min(100.0, epoch / args.epochs * 100.0), 1)
            latest_loss, latest_map50 = get_metrics_from_trainer(trainer)
            best_model = output_dir / 'weights' / 'best.pt'

            write_status(status_path, {
                'state': 'running',
                'message': f'Training berjalan (epoch {epoch}/{args.epochs}).',
                'started_at': started_at,
                'total_epochs': args.epochs,
                'current_epoch': epoch,
                'progress': progress,
                'latest_loss': latest_loss,
                'latest_map50': latest_map50,
                'output_dir': str(output_dir),
                'best_model': str(best_model) if best_model.exists() else None,
                'dataset': dataset_stats,
                'config': {
                    'epochs': args.epochs,
                    'batch_size': args.batch,
                    'learning_rate': args.learning_rate,
                    'model_size': args.model_size,
                    'model_file': model_file,
                },
            })

        model.callbacks['on_fit_epoch_end'].append(on_fit_epoch_end)

        # Titik model citra dilatih ulang menggunakan dataset APD.
        model.train(
            data=str(runtime_yaml),
            epochs=args.epochs,
            imgsz=640,
            batch=args.batch,
            lr0=args.learning_rate,
            project=str(TRAINING_DIR / 'runs'),
            name=run_name,
            exist_ok=False,
            device='cpu',
        )

        best_model = output_dir / "weights" / "best.pt"
        write_status(status_path, {
            "state": "completed",
            "message": "Training selesai.",
            "started_at": started_at,
            "finished_at": datetime.now().isoformat(),
            "total_epochs": args.epochs,
            "current_epoch": args.epochs,
            "progress": 100,
            "output_dir": str(output_dir),
            "best_model": str(best_model) if best_model.exists() else None,
            "dataset": dataset_stats,
            "config": {
                "epochs": args.epochs,
                "batch_size": args.batch,
                "learning_rate": args.learning_rate,
                "model_size": args.model_size,
                "model_file": model_file,
            },
        })
    except Exception as exc:
        write_status(status_path, {
            "state": "failed",
            "message": str(exc),
            "started_at": started_at,
            "finished_at": datetime.now().isoformat(),
            "total_epochs": args.epochs,
            "current_epoch": 0,
            "progress": 0,
            "output_dir": str(output_dir),
            "dataset": dataset_stats,
            "config": {
                "epochs": args.epochs,
                "batch_size": args.batch,
                "learning_rate": args.learning_rate,
                "model_size": args.model_size,
                "model_file": model_file,
            },
        })
        raise


if __name__ == "__main__":
    main()