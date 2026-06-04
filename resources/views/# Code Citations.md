# Code Citations

## License: unknown
https://github.com/SyedTalhaKamal/helping-code/blob/b05f3d58c64a8338995493dd7d4a367e969d870e/HtmlToPdf.html

```
Baik, saya akan memisahkan semua `<style>` dari file HTML ke `labeling.css`:

````css
// filepath: c:\laragon\www\monitoring-apd-nav\public\css\labeling.css
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary-gradient: linear-gradient(135deg, #60b4ff 0%, #a855f7 100%);
  --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
  --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

body { 
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
  color: #e2e8f0;
  min-height: 100vh;
  overflow-x: hidden;
  height: 100%;
  margin: 0;
  padding: 0;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 20% 80%, rgba(96, 180, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
  z-index: -1;
  animation: nebulaShift 25s ease infinite;
}

@keyframes nebulaShift {
  0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
  33% { transform: rotate(120deg) scale(1.05); opacity: 0.6; }
  66% { transform: rotate(240deg) scale(1.02); opacity: 0.7; }
}

html, body { 
  height: 100%; 
}

/* SIDEBAR */
.sidebar {
  width: 260px; 
  position: fixed; 
  top: 0; 
  left: 0; 
  height: 100vh;
  background: rgba(13, 17, 23, 0.95);
  border-right: 1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  z-index: 100; 
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar-logo { 
  padding: 20px; 
  border-bottom: 1px solid rgba(255,255,255,0.08); 
  text-align: center;
}

.sidebar-logo img { 
  width: 48px; 
  height: 48px; 
  border-radius: 50%; 
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid rgba(96, 180, 255, 0.3);
}

.sidebar-logo .brand { 
  font-size: 15px; 
  font-weight: 700; 
  color: #fff;
  margin: 8px 0 4px 0;
}

.sidebar-logo .sub { 
  font-size: 11px; 
  color: rgba(255,255,255,0.4); 
}

.nav-section { 
  padding: 16px 16px 8px; 
  font-size: 10px; 
  font-weight: 700;
  text-transform: uppercase; 
  letter-spacing: 1.2px; 
  color: rgba(255,255,255,0.3); 
}

.nav-item { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 12px 16px;
  border-radius: 10px; 
  color: rgba(255,255,255,0.6); 
  text-decoration: none;
  font-size: 14px; 
  font-weight: 500; 
  margin: 4px 8px;
  transition: all 0.3s ease; 
}

.nav-item:hover { 
  background: rgba(255,255,255,0.1); 
  color: #fff;
  transform: translateX(4px);
}

.nav-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left: 3px solid #60b4ff;
  padding-left: 13px;
}

.nav-item i { 
  font-size: 18px; 
  width: 24px; 
  text-align: center; 
}

/* MAIN CONTENT */
.main-content { 
  margin-left: 260px; 
  padding: 28px; 
  min-height: 100vh; 
  max-width: 1400px;
}

.header-section {
  margin-bottom: 28px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 24px;
}

.header-section h4 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: #fff;
}

.header-section .subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.6);
  margin-bottom: 12px;
}

.header-section .dataset-path {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
  background: rgba(0,0,0,0.3);
  padding: 10px 14px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 8px;
  border-left: 3px solid #22c55e;
}

.header-section .dataset-path code {
  color: #22c55e;
  font-weight: 600;
}

/* TOOLBAR */
.toolbar {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  backdrop-filter: blur(25px);
}

.toolbar-section {
  margin-bottom: 14px;
}

.toolbar-section:last-child {
  margin-bottom: 0;
}

.toolbar-label {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255,255,255,0.6);
  margin-bottom: 10px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.class-btn {
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
  overflow: hidden;
}

.class-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.class-btn:hover::before {
  left: 100%;
}

.class-btn:hover {
  transform: translateY(-2px);
}

.class-btn.person { 
  background: rgba(251,191,36,0.15); 
  color: #fbbf24; 
  border-color: rgba(251,191,36,0.3); 
}

.class-btn.person.active { 
  border-color: #fbbf24; 
  background: rgba(251,191,36,0.3); 
  box-shadow: 0 0 12px rgba(251,191,36,0.2); 
}

.class-btn.helm { 
  background: rgba(239,68,68,0.15); 
  color: #ef4444; 
  border-color: rgba(239,68,68,0.3); 
}

.class-btn.helm.active { 
  border-color: #ef4444; 
  background: rgba(239,68,68,0.3); 
  box-shadow: 0 0 12px rgba(239,68,68,0.2); 
}

.class-btn.rompi { 
  background: rgba(59,130,246,0.15); 
  color: #3b82f6; 
  border-color: rgba(59,130,246,0.3); 
}

.class-btn.rompi.active { 
  border-color: #3b82f6; 
  background: rgba(59,130,246,0.3); 
  box-shadow: 0 0 12px rgba(59,130,246,0.2); 
}

.class-btn.sepatu { 
  background: rgba(34,197,94,0.15); 
  color: #22c55e; 
  border-color: rgba(34,197,94,0.3); 
}

.class-btn.sepatu.active { 
  border-color: #22c55e; 
  background: rgba(34,197,94,0.3); 
  box-shadow: 0 0 12px rgba(34,197,94,0.2); 
}

.class-btn.earmuff { 
  background: rgba(168,85,247,0.15); 
  color: #a855f7; 
  border-color: rgba(168,85,247,0.3); 
}

.class-btn.earmuff.active { 
  border-color: #a855f7; 
  background: rgba(168,85,247,0.3); 
  box-shadow: 0 0 12px rgba(168,85,247,0.2); 
}

.class-btn.masker { 
  background: rgba(249,115,22,0.15); 
  color: #f97316; 
  border-color: rgba(249,115,22,0.3); 
}

.class-btn.masker.active { 
  border-color: #f97316; 
  background: rgba(249,115,22,0.3); 
  box-shadow: 0 0 12px rgba(249,115,22,0.2); 
}

.shortcut-hint {
  font-size: 10px;
  color: rgba(255,255,255,0.4);
  background: rgba(0,0,0,0.3);
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 4px;
}

/* CANVAS */
.canvas-container {
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  width: 100%;
  min-height: 550px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.canvas-container canvas {
  max-width: 100%;
  max-height: 600px;
  display: block;
  cursor: crosshair;
}

.canvas-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 12px;
  padding: 12px 16px;
  background: rgba(255,255,255,0.03);
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.08);
}

.canvas-info-item {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* IMAGE LIST */
.image-list {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 16px;
  max-height: 700px;
  overflow-y: auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.image-list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  padding: 0 4px;
}

.filter-tabs {
  display: flex;
  gap: 6px;
  background: rgba(0,0,0,0.2);
  padding: 4px;
  border-radius: 8px;
  margin-bottom: 14px;
}

.filter-tab {
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  color: rgba(255,255,255,0.6);
  border: none;
  background: transparent;
  white-space: nowrap;
  flex: 1;
}

.filter-tab:hover {
  color: #fff;
  background: rgba(255,255,255,0.05);
}

.filter-tab.active {
  background: rgba(96, 180, 255, 0.3);
  color: #60b4ff;
  border: 1px solid rgba(96, 180, 255, 0.5);
  box-shadow: 0 4px 15px rgba(96, 180, 255, 0.3);
}

.filter-tab .count {
  background: rgba(255,255,255,0.1);
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 10px;
  margin-left: 4px;
  font-weight: 600;
}

.image-stats {
  display: flex;
  gap: 12px;
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.image-stats .stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  padding: 0.5rem;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
}

.image-stats .stat-labeled {
  color: #22c55e;
}

.image-stats .stat-unlabeled {
  color: #f97316;
}

.image-item {
  padding: 12px 12px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  font-size: 13px;
  transition: all 0.2s;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-left: 3px solid transparent;
}

.image-item:hover { 
  background: rgba(255,255,255,0.08); 
  border-left-color: rgba(255,255,255,0.2);
}

.image-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left-color: #60b4ff;
}

.image-item.annotated { 
  border-left-color: #22c55e; 
}

.image-item-name {
  flex: 1;
  cursor: pointer;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.image-item-delete {
  display: none;
  background: rgba(239,68,68,0.2);
  color: #ef4444;
  border: 1px solid rgba(239,68,68,0.3);
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: 8px;
  white-space: nowrap;
}

.image-item:hover .image-item-delete {
  display: inline-block;
}

.image-item-delete:hover {
  background: rgba(239,68,68,0.4);
  color: #ff5555;
}

/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.btn:hover::before {
  left: 100%;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.btn.btn-sm {
  padding: 8px 12px;
  font-size: 12px;
}

/* MODAL */
.modal-content {
  background: #1a1f2e;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5);
  border-radius: 16px;
}

.modal-header {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
  filter: brightness(1.5);
}

.modal-footer {
  border-top: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 0 0 16px 16px;
}

.form-control, 
.form-select {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: white !important;
  border-radius: 8px;
  font-size: 13px;
}

.form-control::placeholder {
  color: rgba(255,255,255,0.4);
}

.form-control:focus, 
.form-select:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: #60b4ff !important;
  box-shadow: 0 0 0 3px rgba(96, 180, 255, 0.1) !important;
  color: white !important;
}

.form-label {
  color: rgba(255,255,255,0.7) !important;
  font-weight: 600;
  margin-bottom: 8px;
}

/* SCROLLBAR */
::-webkit-scrollbar { 
  width: 6px; 
}

::-webkit-scrollbar-track { 
  background: transparent; 
}

::-webkit-scrollbar-thumb { 
  background: rgba(255,255,255,0.15); 
  border-radius: 3px; 
}

::-webkit-scrollbar-thumb:hover { 
  background: rgba(255,255,255,0.25); 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 0;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.show {
    width: 260px;
    transform: translateX(0);
  }
  
  .main-content {
    margin-left: 0;
    padding: 16px;
  }
  
  .toolbar {
    padding: 12px;
  }
  
  .toolbar-group {
    gap: 6px;
  }
  
  .class-btn {
    padding: 8px 10px;
    font-size: 12px;
  }
  
  .row {
    flex-direction: column;
  }
  
  .col-md-3, .col-md-9 {
    flex: 0 0 100%;
  }
  
  .image-list {
    max-height: 400px;
    margin-bottom: 16px;
  }
  
  .canvas-container {
    min-height: 400px;
  }
  
  .header-section {
    padding: 16px;
  }
  
  .header-section h4 {
    font-size: 18px;
  }
}

/* UTILITY CLASSES */
code {
  font-family: 'JetBrains Mono', 'Fira Code', monospace;
  font-size: 0.85em;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.align-items-start {
  align-items: flex-start;
}

.mb-3 {
  margin-bottom: 1rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

.me-1 {
  margin-right: 0.25rem;
}

.me-2 {
  margin-right: 0.5rem;
}

.me-3 {
  margin-right: 1rem;
}

.gap-2 {
  gap: 0.5rem;
}

.gap-3 {
  gap: 1rem;
}

.g-3 {
  gap: 1rem;
}

.row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3 {
  flex: 0 0 25%;
}

.col-md-9 {
  flex: 0 0 75%;
}

/* ANIMATIONS */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeIn
```


## License: unknown
https://github.com/Colbydude/colbydude.com/blob/a5cebaf587036f3237359950e3e96b79c2329502/resources/views/layouts/default.blade.php

```
Baik, saya akan memisahkan semua `<style>` dari file HTML ke `labeling.css`:

````css
// filepath: c:\laragon\www\monitoring-apd-nav\public\css\labeling.css
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary-gradient: linear-gradient(135deg, #60b4ff 0%, #a855f7 100%);
  --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
  --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

body { 
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
  color: #e2e8f0;
  min-height: 100vh;
  overflow-x: hidden;
  height: 100%;
  margin: 0;
  padding: 0;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 20% 80%, rgba(96, 180, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
  z-index: -1;
  animation: nebulaShift 25s ease infinite;
}

@keyframes nebulaShift {
  0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
  33% { transform: rotate(120deg) scale(1.05); opacity: 0.6; }
  66% { transform: rotate(240deg) scale(1.02); opacity: 0.7; }
}

html, body { 
  height: 100%; 
}

/* SIDEBAR */
.sidebar {
  width: 260px; 
  position: fixed; 
  top: 0; 
  left: 0; 
  height: 100vh;
  background: rgba(13, 17, 23, 0.95);
  border-right: 1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  z-index: 100; 
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar-logo { 
  padding: 20px; 
  border-bottom: 1px solid rgba(255,255,255,0.08); 
  text-align: center;
}

.sidebar-logo img { 
  width: 48px; 
  height: 48px; 
  border-radius: 50%; 
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid rgba(96, 180, 255, 0.3);
}

.sidebar-logo .brand { 
  font-size: 15px; 
  font-weight: 700; 
  color: #fff;
  margin: 8px 0 4px 0;
}

.sidebar-logo .sub { 
  font-size: 11px; 
  color: rgba(255,255,255,0.4); 
}

.nav-section { 
  padding: 16px 16px 8px; 
  font-size: 10px; 
  font-weight: 700;
  text-transform: uppercase; 
  letter-spacing: 1.2px; 
  color: rgba(255,255,255,0.3); 
}

.nav-item { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 12px 16px;
  border-radius: 10px; 
  color: rgba(255,255,255,0.6); 
  text-decoration: none;
  font-size: 14px; 
  font-weight: 500; 
  margin: 4px 8px;
  transition: all 0.3s ease; 
}

.nav-item:hover { 
  background: rgba(255,255,255,0.1); 
  color: #fff;
  transform: translateX(4px);
}

.nav-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left: 3px solid #60b4ff;
  padding-left: 13px;
}

.nav-item i { 
  font-size: 18px; 
  width: 24px; 
  text-align: center; 
}

/* MAIN CONTENT */
.main-content { 
  margin-left: 260px; 
  padding: 28px; 
  min-height: 100vh; 
  max-width: 1400px;
}

.header-section {
  margin-bottom: 28px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 24px;
}

.header-section h4 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: #fff;
}

.header-section .subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.6);
  margin-bottom: 12px;
}

.header-section .dataset-path {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
  background: rgba(0,0,0,0.3);
  padding: 10px 14px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 8px;
  border-left: 3px solid #22c55e;
}

.header-section .dataset-path code {
  color: #22c55e;
  font-weight: 600;
}

/* TOOLBAR */
.toolbar {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  backdrop-filter: blur(25px);
}

.toolbar-section {
  margin-bottom: 14px;
}

.toolbar-section:last-child {
  margin-bottom: 0;
}

.toolbar-label {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255,255,255,0.6);
  margin-bottom: 10px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.class-btn {
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
  overflow: hidden;
}

.class-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.class-btn:hover::before {
  left: 100%;
}

.class-btn:hover {
  transform: translateY(-2px);
}

.class-btn.person { 
  background: rgba(251,191,36,0.15); 
  color: #fbbf24; 
  border-color: rgba(251,191,36,0.3); 
}

.class-btn.person.active { 
  border-color: #fbbf24; 
  background: rgba(251,191,36,0.3); 
  box-shadow: 0 0 12px rgba(251,191,36,0.2); 
}

.class-btn.helm { 
  background: rgba(239,68,68,0.15); 
  color: #ef4444; 
  border-color: rgba(239,68,68,0.3); 
}

.class-btn.helm.active { 
  border-color: #ef4444; 
  background: rgba(239,68,68,0.3); 
  box-shadow: 0 0 12px rgba(239,68,68,0.2); 
}

.class-btn.rompi { 
  background: rgba(59,130,246,0.15); 
  color: #3b82f6; 
  border-color: rgba(59,130,246,0.3); 
}

.class-btn.rompi.active { 
  border-color: #3b82f6; 
  background: rgba(59,130,246,0.3); 
  box-shadow: 0 0 12px rgba(59,130,246,0.2); 
}

.class-btn.sepatu { 
  background: rgba(34,197,94,0.15); 
  color: #22c55e; 
  border-color: rgba(34,197,94,0.3); 
}

.class-btn.sepatu.active { 
  border-color: #22c55e; 
  background: rgba(34,197,94,0.3); 
  box-shadow: 0 0 12px rgba(34,197,94,0.2); 
}

.class-btn.earmuff { 
  background: rgba(168,85,247,0.15); 
  color: #a855f7; 
  border-color: rgba(168,85,247,0.3); 
}

.class-btn.earmuff.active { 
  border-color: #a855f7; 
  background: rgba(168,85,247,0.3); 
  box-shadow: 0 0 12px rgba(168,85,247,0.2); 
}

.class-btn.masker { 
  background: rgba(249,115,22,0.15); 
  color: #f97316; 
  border-color: rgba(249,115,22,0.3); 
}

.class-btn.masker.active { 
  border-color: #f97316; 
  background: rgba(249,115,22,0.3); 
  box-shadow: 0 0 12px rgba(249,115,22,0.2); 
}

.shortcut-hint {
  font-size: 10px;
  color: rgba(255,255,255,0.4);
  background: rgba(0,0,0,0.3);
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 4px;
}

/* CANVAS */
.canvas-container {
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  width: 100%;
  min-height: 550px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.canvas-container canvas {
  max-width: 100%;
  max-height: 600px;
  display: block;
  cursor: crosshair;
}

.canvas-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 12px;
  padding: 12px 16px;
  background: rgba(255,255,255,0.03);
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.08);
}

.canvas-info-item {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* IMAGE LIST */
.image-list {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 16px;
  max-height: 700px;
  overflow-y: auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.image-list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  padding: 0 4px;
}

.filter-tabs {
  display: flex;
  gap: 6px;
  background: rgba(0,0,0,0.2);
  padding: 4px;
  border-radius: 8px;
  margin-bottom: 14px;
}

.filter-tab {
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  color: rgba(255,255,255,0.6);
  border: none;
  background: transparent;
  white-space: nowrap;
  flex: 1;
}

.filter-tab:hover {
  color: #fff;
  background: rgba(255,255,255,0.05);
}

.filter-tab.active {
  background: rgba(96, 180, 255, 0.3);
  color: #60b4ff;
  border: 1px solid rgba(96, 180, 255, 0.5);
  box-shadow: 0 4px 15px rgba(96, 180, 255, 0.3);
}

.filter-tab .count {
  background: rgba(255,255,255,0.1);
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 10px;
  margin-left: 4px;
  font-weight: 600;
}

.image-stats {
  display: flex;
  gap: 12px;
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.image-stats .stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  padding: 0.5rem;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
}

.image-stats .stat-labeled {
  color: #22c55e;
}

.image-stats .stat-unlabeled {
  color: #f97316;
}

.image-item {
  padding: 12px 12px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  font-size: 13px;
  transition: all 0.2s;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-left: 3px solid transparent;
}

.image-item:hover { 
  background: rgba(255,255,255,0.08); 
  border-left-color: rgba(255,255,255,0.2);
}

.image-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left-color: #60b4ff;
}

.image-item.annotated { 
  border-left-color: #22c55e; 
}

.image-item-name {
  flex: 1;
  cursor: pointer;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.image-item-delete {
  display: none;
  background: rgba(239,68,68,0.2);
  color: #ef4444;
  border: 1px solid rgba(239,68,68,0.3);
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: 8px;
  white-space: nowrap;
}

.image-item:hover .image-item-delete {
  display: inline-block;
}

.image-item-delete:hover {
  background: rgba(239,68,68,0.4);
  color: #ff5555;
}

/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.btn:hover::before {
  left: 100%;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.btn.btn-sm {
  padding: 8px 12px;
  font-size: 12px;
}

/* MODAL */
.modal-content {
  background: #1a1f2e;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5);
  border-radius: 16px;
}

.modal-header {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
  filter: brightness(1.5);
}

.modal-footer {
  border-top: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 0 0 16px 16px;
}

.form-control, 
.form-select {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: white !important;
  border-radius: 8px;
  font-size: 13px;
}

.form-control::placeholder {
  color: rgba(255,255,255,0.4);
}

.form-control:focus, 
.form-select:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: #60b4ff !important;
  box-shadow: 0 0 0 3px rgba(96, 180, 255, 0.1) !important;
  color: white !important;
}

.form-label {
  color: rgba(255,255,255,0.7) !important;
  font-weight: 600;
  margin-bottom: 8px;
}

/* SCROLLBAR */
::-webkit-scrollbar { 
  width: 6px; 
}

::-webkit-scrollbar-track { 
  background: transparent; 
}

::-webkit-scrollbar-thumb { 
  background: rgba(255,255,255,0.15); 
  border-radius: 3px; 
}

::-webkit-scrollbar-thumb:hover { 
  background: rgba(255,255,255,0.25); 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 0;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.show {
    width: 260px;
    transform: translateX(0);
  }
  
  .main-content {
    margin-left: 0;
    padding: 16px;
  }
  
  .toolbar {
    padding: 12px;
  }
  
  .toolbar-group {
    gap: 6px;
  }
  
  .class-btn {
    padding: 8px 10px;
    font-size: 12px;
  }
  
  .row {
    flex-direction: column;
  }
  
  .col-md-3, .col-md-9 {
    flex: 0 0 100%;
  }
  
  .image-list {
    max-height: 400px;
    margin-bottom: 16px;
  }
  
  .canvas-container {
    min-height: 400px;
  }
  
  .header-section {
    padding: 16px;
  }
  
  .header-section h4 {
    font-size: 18px;
  }
}

/* UTILITY CLASSES */
code {
  font-family: 'JetBrains Mono', 'Fira Code', monospace;
  font-size: 0.85em;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.align-items-start {
  align-items: flex-start;
}

.mb-3 {
  margin-bottom: 1rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

.me-1 {
  margin-right: 0.25rem;
}

.me-2 {
  margin-right: 0.5rem;
}

.me-3 {
  margin-right: 1rem;
}

.gap-2 {
  gap: 0.5rem;
}

.gap-3 {
  gap: 1rem;
}

.g-3 {
  gap: 1rem;
}

.row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3 {
  flex: 0 0 25%;
}

.col-md-9 {
  flex: 0 0 75%;
}

/* ANIMATIONS */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.fade-in {
  animation: fadeIn 0.3s ease-in;
}

.slide-in-left {
  animation: slideInLeft 0.3s ease-out;
}
````

Sekarang update file `labeling.blade.php` untuk menghapus `<style>` tag:

````html
// filepath: c:\laragon\www\monitoring-apd-nav\resources\views\labeling.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anotasi APD - LabelImg Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/labeling.css') }}">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="https://ui-avatars.com/api/?name=APD&background=0D1117&color=60
```


## License: unknown
https://github.com/Colbydude/colbydude.com/blob/a5cebaf587036f3237359950e3e96b79c2329502/resources/views/layouts/default.blade.php

```
Baik, saya akan memisahkan semua `<style>` dari file HTML ke `labeling.css`:

````css
// filepath: c:\laragon\www\monitoring-apd-nav\public\css\labeling.css
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary-gradient: linear-gradient(135deg, #60b4ff 0%, #a855f7 100%);
  --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
  --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

body { 
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
  color: #e2e8f0;
  min-height: 100vh;
  overflow-x: hidden;
  height: 100%;
  margin: 0;
  padding: 0;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 20% 80%, rgba(96, 180, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
  z-index: -1;
  animation: nebulaShift 25s ease infinite;
}

@keyframes nebulaShift {
  0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
  33% { transform: rotate(120deg) scale(1.05); opacity: 0.6; }
  66% { transform: rotate(240deg) scale(1.02); opacity: 0.7; }
}

html, body { 
  height: 100%; 
}

/* SIDEBAR */
.sidebar {
  width: 260px; 
  position: fixed; 
  top: 0; 
  left: 0; 
  height: 100vh;
  background: rgba(13, 17, 23, 0.95);
  border-right: 1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  z-index: 100; 
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar-logo { 
  padding: 20px; 
  border-bottom: 1px solid rgba(255,255,255,0.08); 
  text-align: center;
}

.sidebar-logo img { 
  width: 48px; 
  height: 48px; 
  border-radius: 50%; 
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid rgba(96, 180, 255, 0.3);
}

.sidebar-logo .brand { 
  font-size: 15px; 
  font-weight: 700; 
  color: #fff;
  margin: 8px 0 4px 0;
}

.sidebar-logo .sub { 
  font-size: 11px; 
  color: rgba(255,255,255,0.4); 
}

.nav-section { 
  padding: 16px 16px 8px; 
  font-size: 10px; 
  font-weight: 700;
  text-transform: uppercase; 
  letter-spacing: 1.2px; 
  color: rgba(255,255,255,0.3); 
}

.nav-item { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 12px 16px;
  border-radius: 10px; 
  color: rgba(255,255,255,0.6); 
  text-decoration: none;
  font-size: 14px; 
  font-weight: 500; 
  margin: 4px 8px;
  transition: all 0.3s ease; 
}

.nav-item:hover { 
  background: rgba(255,255,255,0.1); 
  color: #fff;
  transform: translateX(4px);
}

.nav-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left: 3px solid #60b4ff;
  padding-left: 13px;
}

.nav-item i { 
  font-size: 18px; 
  width: 24px; 
  text-align: center; 
}

/* MAIN CONTENT */
.main-content { 
  margin-left: 260px; 
  padding: 28px; 
  min-height: 100vh; 
  max-width: 1400px;
}

.header-section {
  margin-bottom: 28px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 24px;
}

.header-section h4 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: #fff;
}

.header-section .subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.6);
  margin-bottom: 12px;
}

.header-section .dataset-path {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
  background: rgba(0,0,0,0.3);
  padding: 10px 14px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 8px;
  border-left: 3px solid #22c55e;
}

.header-section .dataset-path code {
  color: #22c55e;
  font-weight: 600;
}

/* TOOLBAR */
.toolbar {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  backdrop-filter: blur(25px);
}

.toolbar-section {
  margin-bottom: 14px;
}

.toolbar-section:last-child {
  margin-bottom: 0;
}

.toolbar-label {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255,255,255,0.6);
  margin-bottom: 10px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.class-btn {
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
  overflow: hidden;
}

.class-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.class-btn:hover::before {
  left: 100%;
}

.class-btn:hover {
  transform: translateY(-2px);
}

.class-btn.person { 
  background: rgba(251,191,36,0.15); 
  color: #fbbf24; 
  border-color: rgba(251,191,36,0.3); 
}

.class-btn.person.active { 
  border-color: #fbbf24; 
  background: rgba(251,191,36,0.3); 
  box-shadow: 0 0 12px rgba(251,191,36,0.2); 
}

.class-btn.helm { 
  background: rgba(239,68,68,0.15); 
  color: #ef4444; 
  border-color: rgba(239,68,68,0.3); 
}

.class-btn.helm.active { 
  border-color: #ef4444; 
  background: rgba(239,68,68,0.3); 
  box-shadow: 0 0 12px rgba(239,68,68,0.2); 
}

.class-btn.rompi { 
  background: rgba(59,130,246,0.15); 
  color: #3b82f6; 
  border-color: rgba(59,130,246,0.3); 
}

.class-btn.rompi.active { 
  border-color: #3b82f6; 
  background: rgba(59,130,246,0.3); 
  box-shadow: 0 0 12px rgba(59,130,246,0.2); 
}

.class-btn.sepatu { 
  background: rgba(34,197,94,0.15); 
  color: #22c55e; 
  border-color: rgba(34,197,94,0.3); 
}

.class-btn.sepatu.active { 
  border-color: #22c55e; 
  background: rgba(34,197,94,0.3); 
  box-shadow: 0 0 12px rgba(34,197,94,0.2); 
}

.class-btn.earmuff { 
  background: rgba(168,85,247,0.15); 
  color: #a855f7; 
  border-color: rgba(168,85,247,0.3); 
}

.class-btn.earmuff.active { 
  border-color: #a855f7; 
  background: rgba(168,85,247,0.3); 
  box-shadow: 0 0 12px rgba(168,85,247,0.2); 
}

.class-btn.masker { 
  background: rgba(249,115,22,0.15); 
  color: #f97316; 
  border-color: rgba(249,115,22,0.3); 
}

.class-btn.masker.active { 
  border-color: #f97316; 
  background: rgba(249,115,22,0.3); 
  box-shadow: 0 0 12px rgba(249,115,22,0.2); 
}

.shortcut-hint {
  font-size: 10px;
  color: rgba(255,255,255,0.4);
  background: rgba(0,0,0,0.3);
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 4px;
}

/* CANVAS */
.canvas-container {
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  width: 100%;
  min-height: 550px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.canvas-container canvas {
  max-width: 100%;
  max-height: 600px;
  display: block;
  cursor: crosshair;
}

.canvas-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 12px;
  padding: 12px 16px;
  background: rgba(255,255,255,0.03);
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.08);
}

.canvas-info-item {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* IMAGE LIST */
.image-list {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 16px;
  max-height: 700px;
  overflow-y: auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.image-list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  padding: 0 4px;
}

.filter-tabs {
  display: flex;
  gap: 6px;
  background: rgba(0,0,0,0.2);
  padding: 4px;
  border-radius: 8px;
  margin-bottom: 14px;
}

.filter-tab {
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  color: rgba(255,255,255,0.6);
  border: none;
  background: transparent;
  white-space: nowrap;
  flex: 1;
}

.filter-tab:hover {
  color: #fff;
  background: rgba(255,255,255,0.05);
}

.filter-tab.active {
  background: rgba(96, 180, 255, 0.3);
  color: #60b4ff;
  border: 1px solid rgba(96, 180, 255, 0.5);
  box-shadow: 0 4px 15px rgba(96, 180, 255, 0.3);
}

.filter-tab .count {
  background: rgba(255,255,255,0.1);
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 10px;
  margin-left: 4px;
  font-weight: 600;
}

.image-stats {
  display: flex;
  gap: 12px;
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.image-stats .stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  padding: 0.5rem;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
}

.image-stats .stat-labeled {
  color: #22c55e;
}

.image-stats .stat-unlabeled {
  color: #f97316;
}

.image-item {
  padding: 12px 12px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  font-size: 13px;
  transition: all 0.2s;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-left: 3px solid transparent;
}

.image-item:hover { 
  background: rgba(255,255,255,0.08); 
  border-left-color: rgba(255,255,255,0.2);
}

.image-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left-color: #60b4ff;
}

.image-item.annotated { 
  border-left-color: #22c55e; 
}

.image-item-name {
  flex: 1;
  cursor: pointer;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.image-item-delete {
  display: none;
  background: rgba(239,68,68,0.2);
  color: #ef4444;
  border: 1px solid rgba(239,68,68,0.3);
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: 8px;
  white-space: nowrap;
}

.image-item:hover .image-item-delete {
  display: inline-block;
}

.image-item-delete:hover {
  background: rgba(239,68,68,0.4);
  color: #ff5555;
}

/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.btn:hover::before {
  left: 100%;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.btn.btn-sm {
  padding: 8px 12px;
  font-size: 12px;
}

/* MODAL */
.modal-content {
  background: #1a1f2e;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5);
  border-radius: 16px;
}

.modal-header {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
  filter: brightness(1.5);
}

.modal-footer {
  border-top: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 0 0 16px 16px;
}

.form-control, 
.form-select {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: white !important;
  border-radius: 8px;
  font-size: 13px;
}

.form-control::placeholder {
  color: rgba(255,255,255,0.4);
}

.form-control:focus, 
.form-select:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: #60b4ff !important;
  box-shadow: 0 0 0 3px rgba(96, 180, 255, 0.1) !important;
  color: white !important;
}

.form-label {
  color: rgba(255,255,255,0.7) !important;
  font-weight: 600;
  margin-bottom: 8px;
}

/* SCROLLBAR */
::-webkit-scrollbar { 
  width: 6px; 
}

::-webkit-scrollbar-track { 
  background: transparent; 
}

::-webkit-scrollbar-thumb { 
  background: rgba(255,255,255,0.15); 
  border-radius: 3px; 
}

::-webkit-scrollbar-thumb:hover { 
  background: rgba(255,255,255,0.25); 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 0;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.show {
    width: 260px;
    transform: translateX(0);
  }
  
  .main-content {
    margin-left: 0;
    padding: 16px;
  }
  
  .toolbar {
    padding: 12px;
  }
  
  .toolbar-group {
    gap: 6px;
  }
  
  .class-btn {
    padding: 8px 10px;
    font-size: 12px;
  }
  
  .row {
    flex-direction: column;
  }
  
  .col-md-3, .col-md-9 {
    flex: 0 0 100%;
  }
  
  .image-list {
    max-height: 400px;
    margin-bottom: 16px;
  }
  
  .canvas-container {
    min-height: 400px;
  }
  
  .header-section {
    padding: 16px;
  }
  
  .header-section h4 {
    font-size: 18px;
  }
}

/* UTILITY CLASSES */
code {
  font-family: 'JetBrains Mono', 'Fira Code', monospace;
  font-size: 0.85em;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.align-items-start {
  align-items: flex-start;
}

.mb-3 {
  margin-bottom: 1rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

.me-1 {
  margin-right: 0.25rem;
}

.me-2 {
  margin-right: 0.5rem;
}

.me-3 {
  margin-right: 1rem;
}

.gap-2 {
  gap: 0.5rem;
}

.gap-3 {
  gap: 1rem;
}

.g-3 {
  gap: 1rem;
}

.row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3 {
  flex: 0 0 25%;
}

.col-md-9 {
  flex: 0 0 75%;
}

/* ANIMATIONS */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.fade-in {
  animation: fadeIn 0.3s ease-in;
}

.slide-in-left {
  animation: slideInLeft 0.3s ease-out;
}
````

Sekarang update file `labeling.blade.php` untuk menghapus `<style>` tag:

````html
// filepath: c:\laragon\www\monitoring-apd-nav\resources\views\labeling.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anotasi APD - LabelImg Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/labeling.css') }}">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="https://ui-avatars.com/api/?name=APD&background=0D1117&color=60
```


## License: unknown
https://github.com/Colbydude/colbydude.com/blob/a5cebaf587036f3237359950e3e96b79c2329502/resources/views/layouts/default.blade.php

```
Baik, saya akan memisahkan semua `<style>` dari file HTML ke `labeling.css`:

````css
// filepath: c:\laragon\www\monitoring-apd-nav\public\css\labeling.css
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary-gradient: linear-gradient(135deg, #60b4ff 0%, #a855f7 100%);
  --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
  --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

body { 
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
  color: #e2e8f0;
  min-height: 100vh;
  overflow-x: hidden;
  height: 100%;
  margin: 0;
  padding: 0;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 20% 80%, rgba(96, 180, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
  z-index: -1;
  animation: nebulaShift 25s ease infinite;
}

@keyframes nebulaShift {
  0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
  33% { transform: rotate(120deg) scale(1.05); opacity: 0.6; }
  66% { transform: rotate(240deg) scale(1.02); opacity: 0.7; }
}

html, body { 
  height: 100%; 
}

/* SIDEBAR */
.sidebar {
  width: 260px; 
  position: fixed; 
  top: 0; 
  left: 0; 
  height: 100vh;
  background: rgba(13, 17, 23, 0.95);
  border-right: 1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  z-index: 100; 
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar-logo { 
  padding: 20px; 
  border-bottom: 1px solid rgba(255,255,255,0.08); 
  text-align: center;
}

.sidebar-logo img { 
  width: 48px; 
  height: 48px; 
  border-radius: 50%; 
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid rgba(96, 180, 255, 0.3);
}

.sidebar-logo .brand { 
  font-size: 15px; 
  font-weight: 700; 
  color: #fff;
  margin: 8px 0 4px 0;
}

.sidebar-logo .sub { 
  font-size: 11px; 
  color: rgba(255,255,255,0.4); 
}

.nav-section { 
  padding: 16px 16px 8px; 
  font-size: 10px; 
  font-weight: 700;
  text-transform: uppercase; 
  letter-spacing: 1.2px; 
  color: rgba(255,255,255,0.3); 
}

.nav-item { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 12px 16px;
  border-radius: 10px; 
  color: rgba(255,255,255,0.6); 
  text-decoration: none;
  font-size: 14px; 
  font-weight: 500; 
  margin: 4px 8px;
  transition: all 0.3s ease; 
}

.nav-item:hover { 
  background: rgba(255,255,255,0.1); 
  color: #fff;
  transform: translateX(4px);
}

.nav-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left: 3px solid #60b4ff;
  padding-left: 13px;
}

.nav-item i { 
  font-size: 18px; 
  width: 24px; 
  text-align: center; 
}

/* MAIN CONTENT */
.main-content { 
  margin-left: 260px; 
  padding: 28px; 
  min-height: 100vh; 
  max-width: 1400px;
}

.header-section {
  margin-bottom: 28px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 24px;
}

.header-section h4 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: #fff;
}

.header-section .subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.6);
  margin-bottom: 12px;
}

.header-section .dataset-path {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
  background: rgba(0,0,0,0.3);
  padding: 10px 14px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 8px;
  border-left: 3px solid #22c55e;
}

.header-section .dataset-path code {
  color: #22c55e;
  font-weight: 600;
}

/* TOOLBAR */
.toolbar {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  backdrop-filter: blur(25px);
}

.toolbar-section {
  margin-bottom: 14px;
}

.toolbar-section:last-child {
  margin-bottom: 0;
}

.toolbar-label {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255,255,255,0.6);
  margin-bottom: 10px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.class-btn {
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
  overflow: hidden;
}

.class-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.class-btn:hover::before {
  left: 100%;
}

.class-btn:hover {
  transform: translateY(-2px);
}

.class-btn.person { 
  background: rgba(251,191,36,0.15); 
  color: #fbbf24; 
  border-color: rgba(251,191,36,0.3); 
}

.class-btn.person.active { 
  border-color: #fbbf24; 
  background: rgba(251,191,36,0.3); 
  box-shadow: 0 0 12px rgba(251,191,36,0.2); 
}

.class-btn.helm { 
  background: rgba(239,68,68,0.15); 
  color: #ef4444; 
  border-color: rgba(239,68,68,0.3); 
}

.class-btn.helm.active { 
  border-color: #ef4444; 
  background: rgba(239,68,68,0.3); 
  box-shadow: 0 0 12px rgba(239,68,68,0.2); 
}

.class-btn.rompi { 
  background: rgba(59,130,246,0.15); 
  color: #3b82f6; 
  border-color: rgba(59,130,246,0.3); 
}

.class-btn.rompi.active { 
  border-color: #3b82f6; 
  background: rgba(59,130,246,0.3); 
  box-shadow: 0 0 12px rgba(59,130,246,0.2); 
}

.class-btn.sepatu { 
  background: rgba(34,197,94,0.15); 
  color: #22c55e; 
  border-color: rgba(34,197,94,0.3); 
}

.class-btn.sepatu.active { 
  border-color: #22c55e; 
  background: rgba(34,197,94,0.3); 
  box-shadow: 0 0 12px rgba(34,197,94,0.2); 
}

.class-btn.earmuff { 
  background: rgba(168,85,247,0.15); 
  color: #a855f7; 
  border-color: rgba(168,85,247,0.3); 
}

.class-btn.earmuff.active { 
  border-color: #a855f7; 
  background: rgba(168,85,247,0.3); 
  box-shadow: 0 0 12px rgba(168,85,247,0.2); 
}

.class-btn.masker { 
  background: rgba(249,115,22,0.15); 
  color: #f97316; 
  border-color: rgba(249,115,22,0.3); 
}

.class-btn.masker.active { 
  border-color: #f97316; 
  background: rgba(249,115,22,0.3); 
  box-shadow: 0 0 12px rgba(249,115,22,0.2); 
}

.shortcut-hint {
  font-size: 10px;
  color: rgba(255,255,255,0.4);
  background: rgba(0,0,0,0.3);
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 4px;
}

/* CANVAS */
.canvas-container {
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  width: 100%;
  min-height: 550px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.canvas-container canvas {
  max-width: 100%;
  max-height: 600px;
  display: block;
  cursor: crosshair;
}

.canvas-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 12px;
  padding: 12px 16px;
  background: rgba(255,255,255,0.03);
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.08);
}

.canvas-info-item {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* IMAGE LIST */
.image-list {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 16px;
  max-height: 700px;
  overflow-y: auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.image-list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  padding: 0 4px;
}

.filter-tabs {
  display: flex;
  gap: 6px;
  background: rgba(0,0,0,0.2);
  padding: 4px;
  border-radius: 8px;
  margin-bottom: 14px;
}

.filter-tab {
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  color: rgba(255,255,255,0.6);
  border: none;
  background: transparent;
  white-space: nowrap;
  flex: 1;
}

.filter-tab:hover {
  color: #fff;
  background: rgba(255,255,255,0.05);
}

.filter-tab.active {
  background: rgba(96, 180, 255, 0.3);
  color: #60b4ff;
  border: 1px solid rgba(96, 180, 255, 0.5);
  box-shadow: 0 4px 15px rgba(96, 180, 255, 0.3);
}

.filter-tab .count {
  background: rgba(255,255,255,0.1);
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 10px;
  margin-left: 4px;
  font-weight: 600;
}

.image-stats {
  display: flex;
  gap: 12px;
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.image-stats .stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  padding: 0.5rem;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
}

.image-stats .stat-labeled {
  color: #22c55e;
}

.image-stats .stat-unlabeled {
  color: #f97316;
}

.image-item {
  padding: 12px 12px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  font-size: 13px;
  transition: all 0.2s;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-left: 3px solid transparent;
}

.image-item:hover { 
  background: rgba(255,255,255,0.08); 
  border-left-color: rgba(255,255,255,0.2);
}

.image-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left-color: #60b4ff;
}

.image-item.annotated { 
  border-left-color: #22c55e; 
}

.image-item-name {
  flex: 1;
  cursor: pointer;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.image-item-delete {
  display: none;
  background: rgba(239,68,68,0.2);
  color: #ef4444;
  border: 1px solid rgba(239,68,68,0.3);
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: 8px;
  white-space: nowrap;
}

.image-item:hover .image-item-delete {
  display: inline-block;
}

.image-item-delete:hover {
  background: rgba(239,68,68,0.4);
  color: #ff5555;
}

/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.btn:hover::before {
  left: 100%;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.btn.btn-sm {
  padding: 8px 12px;
  font-size: 12px;
}

/* MODAL */
.modal-content {
  background: #1a1f2e;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5);
  border-radius: 16px;
}

.modal-header {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
  filter: brightness(1.5);
}

.modal-footer {
  border-top: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 0 0 16px 16px;
}

.form-control, 
.form-select {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: white !important;
  border-radius: 8px;
  font-size: 13px;
}

.form-control::placeholder {
  color: rgba(255,255,255,0.4);
}

.form-control:focus, 
.form-select:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: #60b4ff !important;
  box-shadow: 0 0 0 3px rgba(96, 180, 255, 0.1) !important;
  color: white !important;
}

.form-label {
  color: rgba(255,255,255,0.7) !important;
  font-weight: 600;
  margin-bottom: 8px;
}

/* SCROLLBAR */
::-webkit-scrollbar { 
  width: 6px; 
}

::-webkit-scrollbar-track { 
  background: transparent; 
}

::-webkit-scrollbar-thumb { 
  background: rgba(255,255,255,0.15); 
  border-radius: 3px; 
}

::-webkit-scrollbar-thumb:hover { 
  background: rgba(255,255,255,0.25); 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 0;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.show {
    width: 260px;
    transform: translateX(0);
  }
  
  .main-content {
    margin-left: 0;
    padding: 16px;
  }
  
  .toolbar {
    padding: 12px;
  }
  
  .toolbar-group {
    gap: 6px;
  }
  
  .class-btn {
    padding: 8px 10px;
    font-size: 12px;
  }
  
  .row {
    flex-direction: column;
  }
  
  .col-md-3, .col-md-9 {
    flex: 0 0 100%;
  }
  
  .image-list {
    max-height: 400px;
    margin-bottom: 16px;
  }
  
  .canvas-container {
    min-height: 400px;
  }
  
  .header-section {
    padding: 16px;
  }
  
  .header-section h4 {
    font-size: 18px;
  }
}

/* UTILITY CLASSES */
code {
  font-family: 'JetBrains Mono', 'Fira Code', monospace;
  font-size: 0.85em;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.align-items-start {
  align-items: flex-start;
}

.mb-3 {
  margin-bottom: 1rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

.me-1 {
  margin-right: 0.25rem;
}

.me-2 {
  margin-right: 0.5rem;
}

.me-3 {
  margin-right: 1rem;
}

.gap-2 {
  gap: 0.5rem;
}

.gap-3 {
  gap: 1rem;
}

.g-3 {
  gap: 1rem;
}

.row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3 {
  flex: 0 0 25%;
}

.col-md-9 {
  flex: 0 0 75%;
}

/* ANIMATIONS */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.fade-in {
  animation: fadeIn 0.3s ease-in;
}

.slide-in-left {
  animation: slideInLeft 0.3s ease-out;
}
````

Sekarang update file `labeling.blade.php` untuk menghapus `<style>` tag:

````html
// filepath: c:\laragon\www\monitoring-apd-nav\resources\views\labeling.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anotasi APD - LabelImg Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/labeling.css') }}">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="https://ui-avatars.com/api/?name=APD&background=0D1117&color=60
```


## License: unknown
https://github.com/Colbydude/colbydude.com/blob/a5cebaf587036f3237359950e3e96b79c2329502/resources/views/layouts/default.blade.php

```
Baik, saya akan memisahkan semua `<style>` dari file HTML ke `labeling.css`:

````css
// filepath: c:\laragon\www\monitoring-apd-nav\public\css\labeling.css
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --primary-gradient: linear-gradient(135deg, #60b4ff 0%, #a855f7 100%);
  --success-gradient: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
  --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  --glass-bg: rgba(255,255,255,0.05);
  --glass-border: rgba(255,255,255,0.1);
  --shadow-lg: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  --shadow-xl: 0 35px 60px -12px rgba(0, 0, 0, 0.3);
}

@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

body { 
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
  color: #e2e8f0;
  min-height: 100vh;
  overflow-x: hidden;
  height: 100%;
  margin: 0;
  padding: 0;
}

body::before {
  content: '';
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: 
    radial-gradient(circle at 20% 80%, rgba(96, 180, 255, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 80% 20%, rgba(168, 85, 247, 0.15) 0%, transparent 50%),
    radial-gradient(circle at 40% 40%, rgba(34, 197, 94, 0.1) 0%, transparent 50%);
  z-index: -1;
  animation: nebulaShift 25s ease infinite;
}

@keyframes nebulaShift {
  0%, 100% { transform: rotate(0deg) scale(1); opacity: 0.8; }
  33% { transform: rotate(120deg) scale(1.05); opacity: 0.6; }
  66% { transform: rotate(240deg) scale(1.02); opacity: 0.7; }
}

html, body { 
  height: 100%; 
}

/* SIDEBAR */
.sidebar {
  width: 260px; 
  position: fixed; 
  top: 0; 
  left: 0; 
  height: 100vh;
  background: rgba(13, 17, 23, 0.95);
  border-right: 1px solid rgba(255,255,255,0.08);
  backdrop-filter: blur(12px);
  z-index: 100; 
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
}

.sidebar-logo { 
  padding: 20px; 
  border-bottom: 1px solid rgba(255,255,255,0.08); 
  text-align: center;
}

.sidebar-logo img { 
  width: 48px; 
  height: 48px; 
  border-radius: 50%; 
  object-fit: cover;
  margin-bottom: 12px;
  border: 2px solid rgba(96, 180, 255, 0.3);
}

.sidebar-logo .brand { 
  font-size: 15px; 
  font-weight: 700; 
  color: #fff;
  margin: 8px 0 4px 0;
}

.sidebar-logo .sub { 
  font-size: 11px; 
  color: rgba(255,255,255,0.4); 
}

.nav-section { 
  padding: 16px 16px 8px; 
  font-size: 10px; 
  font-weight: 700;
  text-transform: uppercase; 
  letter-spacing: 1.2px; 
  color: rgba(255,255,255,0.3); 
}

.nav-item { 
  display: flex; 
  align-items: center; 
  gap: 12px; 
  padding: 12px 16px;
  border-radius: 10px; 
  color: rgba(255,255,255,0.6); 
  text-decoration: none;
  font-size: 14px; 
  font-weight: 500; 
  margin: 4px 8px;
  transition: all 0.3s ease; 
}

.nav-item:hover { 
  background: rgba(255,255,255,0.1); 
  color: #fff;
  transform: translateX(4px);
}

.nav-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left: 3px solid #60b4ff;
  padding-left: 13px;
}

.nav-item i { 
  font-size: 18px; 
  width: 24px; 
  text-align: center; 
}

/* MAIN CONTENT */
.main-content { 
  margin-left: 260px; 
  padding: 28px; 
  min-height: 100vh; 
  max-width: 1400px;
}

.header-section {
  margin-bottom: 28px;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 24px;
}

.header-section h4 {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 8px 0;
  color: #fff;
}

.header-section .subtitle {
  font-size: 14px;
  color: rgba(255,255,255,0.6);
  margin-bottom: 12px;
}

.header-section .dataset-path {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
  background: rgba(0,0,0,0.3);
  padding: 10px 14px;
  border-radius: 8px;
  display: inline-block;
  margin-top: 8px;
  border-left: 3px solid #22c55e;
}

.header-section .dataset-path code {
  color: #22c55e;
  font-weight: 600;
}

/* TOOLBAR */
.toolbar {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 12px;
  padding: 18px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  backdrop-filter: blur(25px);
}

.toolbar-section {
  margin-bottom: 14px;
}

.toolbar-section:last-child {
  margin-bottom: 0;
}

.toolbar-label {
  font-size: 12px;
  font-weight: 600;
  color: rgba(255,255,255,0.6);
  margin-bottom: 10px;
  display: block;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.toolbar-group {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.class-btn {
  padding: 10px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 2px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  white-space: nowrap;
  display: flex;
  align-items: center;
  gap: 6px;
  position: relative;
  overflow: hidden;
}

.class-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.class-btn:hover::before {
  left: 100%;
}

.class-btn:hover {
  transform: translateY(-2px);
}

.class-btn.person { 
  background: rgba(251,191,36,0.15); 
  color: #fbbf24; 
  border-color: rgba(251,191,36,0.3); 
}

.class-btn.person.active { 
  border-color: #fbbf24; 
  background: rgba(251,191,36,0.3); 
  box-shadow: 0 0 12px rgba(251,191,36,0.2); 
}

.class-btn.helm { 
  background: rgba(239,68,68,0.15); 
  color: #ef4444; 
  border-color: rgba(239,68,68,0.3); 
}

.class-btn.helm.active { 
  border-color: #ef4444; 
  background: rgba(239,68,68,0.3); 
  box-shadow: 0 0 12px rgba(239,68,68,0.2); 
}

.class-btn.rompi { 
  background: rgba(59,130,246,0.15); 
  color: #3b82f6; 
  border-color: rgba(59,130,246,0.3); 
}

.class-btn.rompi.active { 
  border-color: #3b82f6; 
  background: rgba(59,130,246,0.3); 
  box-shadow: 0 0 12px rgba(59,130,246,0.2); 
}

.class-btn.sepatu { 
  background: rgba(34,197,94,0.15); 
  color: #22c55e; 
  border-color: rgba(34,197,94,0.3); 
}

.class-btn.sepatu.active { 
  border-color: #22c55e; 
  background: rgba(34,197,94,0.3); 
  box-shadow: 0 0 12px rgba(34,197,94,0.2); 
}

.class-btn.earmuff { 
  background: rgba(168,85,247,0.15); 
  color: #a855f7; 
  border-color: rgba(168,85,247,0.3); 
}

.class-btn.earmuff.active { 
  border-color: #a855f7; 
  background: rgba(168,85,247,0.3); 
  box-shadow: 0 0 12px rgba(168,85,247,0.2); 
}

.class-btn.masker { 
  background: rgba(249,115,22,0.15); 
  color: #f97316; 
  border-color: rgba(249,115,22,0.3); 
}

.class-btn.masker.active { 
  border-color: #f97316; 
  background: rgba(249,115,22,0.3); 
  box-shadow: 0 0 12px rgba(249,115,22,0.2); 
}

.shortcut-hint {
  font-size: 10px;
  color: rgba(255,255,255,0.4);
  background: rgba(0,0,0,0.3);
  padding: 2px 6px;
  border-radius: 4px;
  margin-left: 4px;
}

/* CANVAS */
.canvas-container {
  background: #000;
  border-radius: 12px;
  overflow: hidden;
  position: relative;
  width: 100%;
  min-height: 550px;
  display: flex;
  align-items: center;
  justify-content: center;
  border: 1px solid rgba(255,255,255,0.08);
  box-shadow: 0 8px 24px rgba(0,0,0,0.4);
}

.canvas-container canvas {
  max-width: 100%;
  max-height: 600px;
  display: block;
  cursor: crosshair;
}

.canvas-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 12px;
  padding: 12px 16px;
  background: rgba(255,255,255,0.03);
  border-radius: 8px;
  border: 1px solid rgba(255,255,255,0.08);
}

.canvas-info-item {
  font-size: 12px;
  color: rgba(255,255,255,0.5);
}

/* IMAGE LIST */
.image-list {
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 12px;
  padding: 16px;
  max-height: 700px;
  overflow-y: auto;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}

.image-list-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
  font-size: 14px;
  font-weight: 600;
  color: #fff;
  padding: 0 4px;
}

.filter-tabs {
  display: flex;
  gap: 6px;
  background: rgba(0,0,0,0.2);
  padding: 4px;
  border-radius: 8px;
  margin-bottom: 14px;
}

.filter-tab {
  padding: 7px 12px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s;
  color: rgba(255,255,255,0.6);
  border: none;
  background: transparent;
  white-space: nowrap;
  flex: 1;
}

.filter-tab:hover {
  color: #fff;
  background: rgba(255,255,255,0.05);
}

.filter-tab.active {
  background: rgba(96, 180, 255, 0.3);
  color: #60b4ff;
  border: 1px solid rgba(96, 180, 255, 0.5);
  box-shadow: 0 4px 15px rgba(96, 180, 255, 0.3);
}

.filter-tab .count {
  background: rgba(255,255,255,0.1);
  padding: 2px 6px;
  border-radius: 4px;
  font-size: 10px;
  margin-left: 4px;
  font-weight: 600;
}

.image-stats {
  display: flex;
  gap: 12px;
  margin-bottom: 14px;
  padding-bottom: 14px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.image-stats .stat {
  display: flex;
  align-items: center;
  gap: 6px;
  font-size: 12px;
  font-weight: 500;
  padding: 0.5rem;
  border-radius: 8px;
  background: rgba(255,255,255,0.05);
}

.image-stats .stat-labeled {
  color: #22c55e;
}

.image-stats .stat-unlabeled {
  color: #f97316;
}

.image-item {
  padding: 12px 12px;
  border-radius: 8px;
  cursor: pointer;
  margin-bottom: 6px;
  font-size: 13px;
  transition: all 0.2s;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-left: 3px solid transparent;
}

.image-item:hover { 
  background: rgba(255,255,255,0.08); 
  border-left-color: rgba(255,255,255,0.2);
}

.image-item.active { 
  background: rgba(96, 180, 255, 0.2); 
  color: #60b4ff;
  border-left-color: #60b4ff;
}

.image-item.annotated { 
  border-left-color: #22c55e; 
}

.image-item-name {
  flex: 1;
  cursor: pointer;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.image-item-delete {
  display: none;
  background: rgba(239,68,68,0.2);
  color: #ef4444;
  border: 1px solid rgba(239,68,68,0.3);
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 11px;
  cursor: pointer;
  transition: all 0.2s;
  margin-left: 8px;
  white-space: nowrap;
}

.image-item:hover .image-item-delete {
  display: inline-block;
}

.image-item-delete:hover {
  background: rgba(239,68,68,0.4);
  color: #ff5555;
}

/* BUTTONS */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  border: 1px solid transparent;
  cursor: pointer;
  transition: all 0.3s;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s;
}

.btn:hover::before {
  left: 100%;
}

.btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.3);
}

.btn.btn-sm {
  padding: 8px 12px;
  font-size: 12px;
}

/* MODAL */
.modal-content {
  background: #1a1f2e;
  border: 1px solid rgba(255,255,255,0.1);
  box-shadow: 0 20px 60px rgba(0,0,0,0.5);
  border-radius: 16px;
}

.modal-header {
  border-bottom: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 16px 16px 0 0;
}

.modal-header .btn-close {
  filter: brightness(1.5);
}

.modal-footer {
  border-top: 1px solid rgba(255,255,255,0.1);
  background: rgba(255,255,255,0.02);
  border-radius: 0 0 16px 16px;
}

.form-control, 
.form-select {
  background: rgba(255,255,255,0.05) !important;
  border: 1px solid rgba(255,255,255,0.15) !important;
  color: white !important;
  border-radius: 8px;
  font-size: 13px;
}

.form-control::placeholder {
  color: rgba(255,255,255,0.4);
}

.form-control:focus, 
.form-select:focus {
  background: rgba(255,255,255,0.08) !important;
  border-color: #60b4ff !important;
  box-shadow: 0 0 0 3px rgba(96, 180, 255, 0.1) !important;
  color: white !important;
}

.form-label {
  color: rgba(255,255,255,0.7) !important;
  font-weight: 600;
  margin-bottom: 8px;
}

/* SCROLLBAR */
::-webkit-scrollbar { 
  width: 6px; 
}

::-webkit-scrollbar-track { 
  background: transparent; 
}

::-webkit-scrollbar-thumb { 
  background: rgba(255,255,255,0.15); 
  border-radius: 3px; 
}

::-webkit-scrollbar-thumb:hover { 
  background: rgba(255,255,255,0.25); 
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .sidebar {
    width: 0;
    transform: translateX(-100%);
    transition: transform 0.3s;
  }
  
  .sidebar.show {
    width: 260px;
    transform: translateX(0);
  }
  
  .main-content {
    margin-left: 0;
    padding: 16px;
  }
  
  .toolbar {
    padding: 12px;
  }
  
  .toolbar-group {
    gap: 6px;
  }
  
  .class-btn {
    padding: 8px 10px;
    font-size: 12px;
  }
  
  .row {
    flex-direction: column;
  }
  
  .col-md-3, .col-md-9 {
    flex: 0 0 100%;
  }
  
  .image-list {
    max-height: 400px;
    margin-bottom: 16px;
  }
  
  .canvas-container {
    min-height: 400px;
  }
  
  .header-section {
    padding: 16px;
  }
  
  .header-section h4 {
    font-size: 18px;
  }
}

/* UTILITY CLASSES */
code {
  font-family: 'JetBrains Mono', 'Fira Code', monospace;
  font-size: 0.85em;
}

.d-flex {
  display: flex;
}

.justify-content-between {
  justify-content: space-between;
}

.align-items-center {
  align-items: center;
}

.align-items-start {
  align-items: flex-start;
}

.mb-3 {
  margin-bottom: 1rem;
}

.mb-4 {
  margin-bottom: 1.5rem;
}

.me-1 {
  margin-right: 0.25rem;
}

.me-2 {
  margin-right: 0.5rem;
}

.me-3 {
  margin-right: 1rem;
}

.gap-2 {
  gap: 0.5rem;
}

.gap-3 {
  gap: 1rem;
}

.g-3 {
  gap: 1rem;
}

.row {
  display: flex;
  flex-wrap: wrap;
}

.col-md-3 {
  flex: 0 0 25%;
}

.col-md-9 {
  flex: 0 0 75%;
}

/* ANIMATIONS */
@keyframes slideInLeft {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

.fade-in {
  animation: fadeIn 0.3s ease-in;
}

.slide-in-left {
  animation: slideInLeft 0.3s ease-out;
}
````

Sekarang update file `labeling.blade.php` untuk menghapus `<style>` tag:

````html
// filepath: c:\laragon\www\monitoring-apd-nav\resources\views\labeling.blade.php
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Anotasi APD - LabelImg Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/labeling.css') }}">
</head>
<body>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <img src="https://ui-avatars.com/api/?name=APD&background=0D1117&color=60
```

