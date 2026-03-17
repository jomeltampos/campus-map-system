// assets/map-editor.js
// Line/Route Editor Module

const LineEditor = {
    paths: [],
    selectedPath: null,
    drawingMode: false,
    currentPoints: [],
    tempLine: null,
    snapToIcons: true,
    
    init() {
        this.loadPaths();
        this.setupEventListeners();
    },
    
    loadPaths() {
        fetch('api/get_lines.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.paths = data.data;
                    this.renderPaths();
                }
            });
    },
    
    renderPaths() {
        const canvas = document.getElementById('pathCanvas') || this.createCanvas();
        const ctx = canvas.getContext('2d');
        const container = document.getElementById('mapContainer');
        
        canvas.width = container.offsetWidth;
        canvas.height = container.offsetHeight;
        
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        this.paths.forEach(path => {
            if (path.points && path.points.length > 0) {
                this.drawPath(ctx, path);
            }
        });
    },
    
    drawPath(ctx, path) {
        if (!path.points || path.points.length < 2) return;
        
        ctx.beginPath();
        ctx.strokeStyle = path.path_color;
        ctx.lineWidth = path.path_width || 3;
        
        if (path.path_style === 'dashed') {
            ctx.setLineDash([10, 5]);
        } else {
            ctx.setLineDash([]);
        }
        
        const first = path.points[0];
        ctx.moveTo(
            (first.x / 100) * ctx.canvas.width,
            (first.y / 100) * ctx.canvas.height
        );
        
        path.points.forEach(point => {
            ctx.lineTo(
                (point.x / 100) * ctx.canvas.width,
                (point.y / 100) * ctx.canvas.height
            );
        });
        
        ctx.stroke();
        
        // Draw direction arrows for bidirectional
        if (path.points.some(p => p.is_bidirectional)) {
            this.drawArrows(ctx, path);
        }
    },
    
    drawArrows(ctx, path) {
        ctx.fillStyle = path.path_color;
        ctx.setLineDash([]);
        
        for (let i = 0; i < path.points.length - 1; i++) {
            const p1 = path.points[i];
            const p2 = path.points[i + 1];
            
            const x1 = (p1.x / 100) * ctx.canvas.width;
            const y1 = (p1.y / 100) * ctx.canvas.height;
            const x2 = (p2.x / 100) * ctx.canvas.width;
            const y2 = (p2.y / 100) * ctx.canvas.height;
            
            // Midpoint
            const mx = (x1 + x2) / 2;
            const my = (y1 + y2) / 2;
            
            // Direction
            const angle = Math.atan2(y2 - y1, x2 - x1);
            
            // Draw arrow
            ctx.save();
            ctx.translate(mx, my);
            ctx.rotate(angle);
            
            ctx.beginPath();
            ctx.moveTo(0, 0);
            ctx.lineTo(-10, -5);
            ctx.lineTo(-10, 5);
            ctx.closePath();
            ctx.fill();
            
            // Bidirectional arrow
            if (p1.is_bidirectional || p2.is_bidirectional) {
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.lineTo(10, -5);
                ctx.lineTo(10, 5);
                ctx.closePath();
                ctx.fill();
            }
            
            ctx.restore();
        }
    },
    
    createCanvas() {
        const canvas = document.createElement('canvas');
        canvas.id = 'pathCanvas';
        canvas.style.position = 'absolute';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.pointerEvents = 'none';
        canvas.style.zIndex = '15';
        
        document.getElementById('mapContainer').appendChild(canvas);
        
        // Redraw on resize
        window.addEventListener('resize', () => this.renderPaths());
        
        return canvas;
    },
    
    startDrawing() {
        this.drawingMode = true;
        this.currentPoints = [];
        
        const container = document.getElementById('mapContainer');
        container.style.cursor = 'crosshair';
        
        const handleClick = (e) => {
            if (!this.drawingMode) return;
            
            const rect = container.getBoundingClientRect();
            let x = ((e.clientX - rect.left) / rect.width) * 100;
            let y = ((e.clientY - rect.top) / rect.height) * 100;
            
            // Snap to icons
            if (this.snapToIcons && window.rooms) {
                const snapThreshold = 5; // pixels
                let snapped = false;
                
                window.rooms.forEach(room => {
                    const roomX = (room.x / 100) * rect.width;
                    const roomY = (room.y / 100) * rect.height;
                    const clickX = e.clientX - rect.left;
                    const clickY = e.clientY - rect.top;
                    
                    const distance = Math.sqrt(
                        Math.pow(clickX - roomX, 2) + 
                        Math.pow(clickY - roomY, 2)
                    );
                    
                    if (distance < snapThreshold) {
                        x = room.x;
                        y = room.y;
                        snapped = true;
                    }
                });
            }
            
            this.currentPoints.push({ x, y, type: 'waypoint' });
            this.drawTempLine();
            
            if (this.currentPoints.length >= 2) {
                this.showPathDialog();
            }
        };
        
        container.addEventListener('click', handleClick);
        
        // Store handler for cleanup
        this.clickHandler = handleClick;
    },
    
    drawTempLine() {
        const canvas = document.getElementById('pathCanvas');
        const ctx = canvas.getContext('2d');
        
        // Redraw all paths
        this.renderPaths();
        
        // Draw temporary line
        if (this.currentPoints.length > 0) {
            ctx.beginPath();
            ctx.strokeStyle = '#ffd966';
            ctx.lineWidth = 3;
            ctx.setLineDash([5, 5]);
            
            const first = this.currentPoints[0];
            ctx.moveTo(
                (first.x / 100) * canvas.width,
                (first.y / 100) * canvas.height
            );
            
            this.currentPoints.forEach(point => {
                ctx.lineTo(
                    (point.x / 100) * canvas.width,
                    (point.y / 100) * canvas.height
                );
            });
            
            ctx.stroke();
            ctx.setLineDash([]);
            
            // Draw points
            this.currentPoints.forEach(point => {
                ctx.beginPath();
                ctx.fillStyle = '#ffd966';
                ctx.arc(
                    (point.x / 100) * canvas.width,
                    (point.y / 100) * canvas.height,
                    5, 0, 2 * Math.PI
                );
                ctx.fill();
            });
        }
    },
    
    showPathDialog() {
        const html = `
            <div class="modal" id="pathModal" style="display: flex;">
                <div class="modal-content" style="width: 500px;">
                    <h3><i class="fas fa-route"></i> Save Path</h3>
                    <input type="text" id="pathName" placeholder="Path Name" value="Path ${this.paths.length + 1}" style="width:100%; padding:10px; margin:10px 0;">
                    
                    <div style="display:flex; gap:10px; margin:10px 0;">
                        <label>Color:</label>
                        <input type="color" id="pathColor" value="#3498db">
                        
                        <label>Width:</label>
                        <input type="number" id="pathWidth" value="3" min="1" max="10" style="width:60px;">
                    </div>
                    
                    <div style="margin:10px 0;">
                        <label>
                            <input type="checkbox" id="bidirectional" checked> 
                            Bidirectional (two-way arrows)
                        </label>
                    </div>
                    
                    <div style="margin:10px 0;">
                        <label>Style:</label>
                        <select id="pathStyle">
                            <option value="solid">Solid Line</option>
                            <option value="dashed">Dashed Line</option>
                        </select>
                    </div>
                    
                    <div class="modal-buttons">
                        <button class="action-btn success" onclick="LineEditor.savePath()">SAVE</button>
                        <button class="action-btn danger" onclick="LineEditor.cancelDrawing()">CANCEL</button>
                    </div>
                </div>
            </div>
        `;
        
        const modalContainer = document.createElement('div');
        modalContainer.innerHTML = html;
        document.body.appendChild(modalContainer);
    },
    
    savePath() {
        const name = document.getElementById('pathName').value;
        const color = document.getElementById('pathColor').value;
        const width = parseInt(document.getElementById('pathWidth').value);
        const style = document.getElementById('pathStyle').value;
        const bidirectional = document.getElementById('bidirectional').checked;
        
        // Mark points as bidirectional
        this.currentPoints = this.currentPoints.map(p => ({
            ...p,
            is_bidirectional: bidirectional,
            type: 'waypoint'
        }));
        
        const newPath = {
            id: Date.now(),
            name: name,
            color: color,
            width: width,
            style: style,
            points: this.currentPoints
        };
        
        this.paths.push(newPath);
        this.renderPaths();
        
        this.cancelDrawing();
        showToast('Path saved!');
    },
    
    cancelDrawing() {
        this.drawingMode = false;
        this.currentPoints = [];
        
        const container = document.getElementById('mapContainer');
        container.style.cursor = 'default';
        
        if (this.clickHandler) {
            container.removeEventListener('click', this.clickHandler);
        }
        
        const modal = document.getElementById('pathModal');
        if (modal) modal.remove();
        
        this.renderPaths();
    },
    
    clearAllPaths() {
        if (confirm('Clear all paths?')) {
            this.paths = [];
            this.renderPaths();
        }
    },
    
    saveToDatabase() {
        fetch('api/save_lines.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(this.paths)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('✅ Paths saved to database!');
            } else {
                showToast('❌ Error: ' + data.message);
            }
        });
    }
};

// Animation Module
const RouteAnimation = {
    active: false,
    position: 0,
    path: null,
    speed: 2,
    
    start(pathId) {
        this.active = true;
        this.position = 0;
        this.path = LineEditor.paths.find(p => p.id === pathId) || LineEditor.paths[0];
        
        if (!this.path || !this.path.points || this.path.points.length < 2) {
            showToast('No valid path for animation');
            return;
        }
        
        this.animate();
    },
    
    animate() {
        if (!this.active || !this.path) return;
        
        const canvas = document.getElementById('pathCanvas');
        const ctx = canvas.getContext('2d');
        
        // Calculate position along path
        const totalLength = this.getPathLength(this.path);
        const targetDistance = (this.position / 100) * totalLength;
        
        let currentDistance = 0;
        let point = this.path.points[0];
        
        for (let i = 0; i < this.path.points.length - 1; i++) {
            const p1 = this.path.points[i];
            const p2 = this.path.points[i + 1];
            
            const segmentLength = Math.sqrt(
                Math.pow(p2.x - p1.x, 2) + 
                Math.pow(p2.y - p1.y, 2)
            );
            
            if (currentDistance + segmentLength >= targetDistance) {
                const segmentProgress = (targetDistance - currentDistance) / segmentLength;
                
                point = {
                    x: p1.x + (p2.x - p1.x) * segmentProgress,
                    y: p1.y + (p2.y - p1.y) * segmentProgress
                };
                break;
            }
            
            currentDistance += segmentLength;
        }
        
        // Draw dot
        ctx.beginPath();
        ctx.fillStyle = '#e74c3c';
        ctx.arc(
            (point.x / 100) * canvas.width,
            (point.y / 100) * canvas.height,
            8, 0, 2 * Math.PI
        );
        ctx.fill();
        ctx.strokeStyle = 'white';
        ctx.lineWidth = 2;
        ctx.stroke();
        
        // Update position
        this.position += this.speed;
        if (this.position > 100) this.position = 0;
        
        requestAnimationFrame(() => this.animate());
    },
    
    getPathLength(path) {
        let length = 0;
        for (let i = 0; i < path.points.length - 1; i++) {
            const p1 = path.points[i];
            const p2 = path.points[i + 1];
            length += Math.sqrt(
                Math.pow(p2.x - p1.x, 2) + 
                Math.pow(p2.y - p1.y, 2)
            );
        }
        return length;
    },
    
    stop() {
        this.active = false;
    }
};

// Initialize on page load
window.addEventListener('load', () => {
    if (typeof adminMode !== 'undefined' && adminMode) {
        setTimeout(() => {
            LineEditor.init();
        }, 500);
    }
});