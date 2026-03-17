// assets/script.js

const API = {
    getIcons: 'api/get_icons.php',
    saveIcons: 'admin/save_icons.php'
};

const iconColors = {
    'school': '#c44536',
    'dumbbell': '#2e86ab',
    'book-open': '#f4d03f',
    'building': '#5d6d7e',
    'chalkboard-teacher': '#e74c3c',
    'laptop': '#1e8449',
    'users': '#f39c12',
    'utensils': '#e67e22',
    'flask': '#8e44ad',
    'couch': '#e67e22',
    'futbol': '#27ae60',
    'tree': '#16a085',
    'car': '#7f8c8d',
    'map-signs': '#3498db'
};

// Global variables
let rooms = [];
let selectedIcon = 'school';
let selectedRoomId = null;
let isPlacingMode = false;
let editMode = false;
let zoomLevel = 1;
let showGrid = false;
let snapToGrid = false;

// Initialize
window.onload = function() {
    loadIcons();
    populateIconGrid();
    startLiveTime();
    checkImage();
    setupEventListeners();
};

function setupEventListeners() {
    document.getElementById('mapContainer').addEventListener('mousemove', updateCoordinates);
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Delete' && selectedRoomId && adminMode) {
            deleteRoom(selectedRoomId);
        }
        if (e.key === 'Escape') {
            if (isPlacingMode) cancelPlacing();
            closeModal();
        }
    });
}

function loadIcons() {
    fetch(API.getIcons)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                rooms = data.data;
                renderIcons();
                updateRoomGrid();
                showToast(`Loaded ${data.count} icons`);
            } else {
                showToast('Failed to load icons');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error loading icons');
        });
}

function renderIcons() {
    const overlay = document.getElementById('iconOverlay');
    if (!overlay) return;
    
    overlay.innerHTML = '';
    
    rooms.forEach(room => {
        const marker = document.createElement('div');
        marker.className = `icon-marker ${editMode && adminMode ? 'draggable' : ''}`;
        marker.style.left = room.x + '%';
        marker.style.top = room.y + '%';
        marker.setAttribute('data-id', room.id);
        
        marker.innerHTML = `
            <div class="icon-content ${selectedRoomId === room.id ? 'selected' : ''}" 
                 data-type="${room.name}"
                 onclick="selectRoom(${room.id})">
                <i class="fas fa-${room.icon}" style="color: ${iconColors[room.icon] || '#2b3a67'};"></i>
                ${adminMode ? '<span class="delete-btn" onclick="deleteRoom(' + room.id + ', event)"><i class="fas fa-times"></i></span>' : ''}
            </div>
        `;
        
        if (editMode && adminMode) {
            makeDraggable(marker, room.id);
        }
        
        overlay.appendChild(marker);
    });
    
    const roomCount = document.getElementById('roomCount');
    if (roomCount) roomCount.innerHTML = rooms.length;
    
    const roomCountGrid = document.getElementById('roomCountGrid');
    if (roomCountGrid) roomCountGrid.innerHTML = rooms.length;
    
    updateSelectionInfo();
}

function makeDraggable(element, roomId) {
    if (!adminMode) return;
    
    let pos1 = 0, pos2 = 0, pos3 = 0, pos4 = 0;
    
    element.onmousedown = dragMouseDown;
    
    function dragMouseDown(e) {
        if (!editMode || !adminMode) return;
        e.preventDefault();
        pos3 = e.clientX;
        pos4 = e.clientY;
        document.onmouseup = closeDragElement;
        document.onmousemove = elementDrag;
        element.style.cursor = 'grabbing';
    }
    
    function elementDrag(e) {
        e.preventDefault();
        pos1 = pos3 - e.clientX;
        pos2 = pos4 - e.clientY;
        pos3 = e.clientX;
        pos4 = e.clientY;
        
        const container = document.getElementById('mapContainer');
        let newLeft = element.offsetLeft - pos1;
        let newTop = element.offsetTop - pos2;
        
        let leftPercent = (newLeft / container.offsetWidth) * 100;
        let topPercent = (newTop / container.offsetHeight) * 100;
        
        if (snapToGrid) {
            leftPercent = Math.round(leftPercent / 5) * 5;
            topPercent = Math.round(topPercent / 5) * 5;
        }
        
        leftPercent = Math.max(0, Math.min(100, leftPercent));
        topPercent = Math.max(0, Math.min(100, topPercent));
        
        element.style.left = leftPercent + '%';
        element.style.top = topPercent + '%';
        
        const room = rooms.find(r => r.id === roomId);
        if (room) {
            room.x = leftPercent;
            room.y = topPercent;
            if (selectedRoomId === roomId) {
                document.getElementById('positionInfo').innerHTML = `(${Math.round(leftPercent)}%, ${Math.round(topPercent)}%)`;
            }
        }
    }
    
    function closeDragElement() {
        document.onmouseup = null;
        document.onmousemove = null;
        element.style.cursor = editMode ? 'grab' : 'pointer';
    }
}

function selectRoom(id) {
    selectedRoomId = id;
    const room = rooms.find(r => r.id === id);
    if (room) {
        document.getElementById('selectedInfo').innerHTML = room.name;
        document.getElementById('positionInfo').innerHTML = `(${Math.round(room.x)}%, ${Math.round(room.y)}%)`;
        
        document.querySelectorAll('.icon-option').forEach(opt => {
            if (opt.dataset.icon === room.icon) {
                opt.classList.add('selected');
            } else {
                opt.classList.remove('selected');
            }
        });
    }
    renderIcons();
    updateRoomGrid();
}

function updateSelectionInfo() {
    if (selectedRoomId) {
        const room = rooms.find(r => r.id === selectedRoomId);
        if (room) {
            document.getElementById('selectedInfo').innerHTML = room.name;
            document.getElementById('positionInfo').innerHTML = `(${Math.round(room.x)}%, ${Math.round(room.y)}%)`;
        }
    }
}

function updateRoomGrid() {
    const grid = document.getElementById('roomGrid');
    if (!grid) return;
    
    grid.innerHTML = '';
    
    rooms.forEach(room => {
        const div = document.createElement('div');
        div.className = `room-item ${selectedRoomId === room.id ? 'selected' : ''}`;
        div.onclick = () => selectRoom(room.id);
        div.innerHTML = `<i class="fas fa-${room.icon}" style="color: ${iconColors[room.icon] || '#2b3a67'};"></i>`;
        grid.appendChild(div);
    });
}

function populateIconGrid() {
    const grid = document.getElementById('iconGrid');
    if (!grid) return;
    
    Object.keys(iconColors).forEach(icon => {
        const div = document.createElement('div');
        div.className = 'icon-option';
        div.setAttribute('data-icon', icon);
        div.onclick = () => selectPaletteIcon(icon, div);
        div.innerHTML = `
            <i class="fas fa-${icon}" style="color: ${iconColors[icon]};"></i>
            <span>${icon}</span>
        `;
        grid.appendChild(div);
    });
}

function selectPaletteIcon(icon, element) {
    selectedIcon = icon;
    document.querySelectorAll('.icon-option').forEach(opt => opt.classList.remove('selected'));
    element.classList.add('selected');
    
    if (selectedRoomId && adminMode) {
        const room = rooms.find(r => r.id === selectedRoomId);
        if (room) {
            room.icon = icon;
            renderIcons();
            updateRoomGrid();
            showToast(`Icon changed to ${icon}`);
        }
    }
}

function deleteRoom(id, event) {
    if (!adminMode) return;
    if (event) event.stopPropagation();
    
    if (confirm('Delete this icon?')) {
        rooms = rooms.filter(r => r.id !== id);
        if (selectedRoomId === id) {
            selectedRoomId = null;
            document.getElementById('selectedInfo').innerHTML = 'None';
            document.getElementById('positionInfo').innerHTML = '-';
        }
        renderIcons();
        updateRoomGrid();
        showToast('Icon deleted');
    }
}

function addNewIcon() {
    if (!adminMode) {
        showToast('Admin only!');
        return;
    }
    document.getElementById('addModal').classList.add('active');
}

function startPlacingIcon() {
    if (!adminMode) return;
    
    const iconType = document.getElementById('newIconType').value;
    const roomName = document.getElementById('newRoomName').value || 
                    document.getElementById('newIconType').selectedOptions[0].text.split(' ')[1];
    
    selectedIcon = iconType;
    isPlacingMode = true;
    closeModal();
    
    const container = document.getElementById('mapContainer');
    container.classList.add('placing');
    container.style.cursor = 'crosshair';
    
    const placeIcon = (e) => {
        if (!isPlacingMode) return;
        
        const rect = container.getBoundingClientRect();
        let x = ((e.clientX - rect.left) / rect.width) * 100;
        let y = ((e.clientY - rect.top) / rect.height) * 100;
        
        if (snapToGrid) {
            x = Math.round(x / 5) * 5;
            y = Math.round(y / 5) * 5;
        }
        
        x = Math.max(0, Math.min(100, x));
        y = Math.max(0, Math.min(100, y));
        
        const newId = rooms.length > 0 ? Math.max(...rooms.map(r => r.id)) + 1 : 1;
        
        rooms.push({
            id: newId,
            name: roomName.toUpperCase(),
            icon: selectedIcon,
            x: x,
            y: y
        });
        
        renderIcons();
        updateRoomGrid();
        showToast(`Added ${roomName}`);
        
        container.classList.remove('placing');
        container.style.cursor = 'default';
        container.removeEventListener('click', placeIcon);
        isPlacingMode = false;
    };
    
    container.addEventListener('click', placeIcon);
}

function cancelPlacing() {
    isPlacingMode = false;
    document.getElementById('mapContainer').classList.remove('placing');
    document.getElementById('mapContainer').style.cursor = 'default';
}

function saveToDatabase() {
    if (!adminMode) {
        showToast('Admin only!');
        return;
    }
    
    showToast('Saving...');
    
    fetch(API.saveIcons, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(rooms)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('✅ Saved to database!');
        } else {
            showToast('❌ Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('❌ Error saving');
    });
}

function toggleEditMode() {
    if (!adminMode) return;
    
    editMode = !editMode;
    const btn = document.getElementById('editModeMainBtn');
    
    if (editMode) {
        btn.innerHTML = '<i class="fas fa-check"></i> DRAG MODE: ON';
        btn.style.background = '#27ae60';
        showToast('Drag mode ON - You can move icons');
    } else {
        btn.innerHTML = '<i class="fas fa-arrows-alt"></i> DRAG MODE: OFF';
        btn.style.background = '#e67e22';
        showToast('Drag mode OFF');
    }
    
    renderIcons();
}

function toggleGrid() {
    if (!adminMode) return;
    
    showGrid = !showGrid;
    const btn = document.getElementById('gridBtn');
    const overlay = document.getElementById('gridOverlay');
    
    if (showGrid) {
        btn.classList.add('active');
        drawGrid();
        overlay.style.display = 'block';
    } else {
        btn.classList.remove('active');
        overlay.style.display = 'none';
    }
}

function drawGrid() {
    const overlay = document.getElementById('gridOverlay');
    const canvas = document.createElement('canvas');
    canvas.width = overlay.offsetWidth || 800;
    canvas.height = overlay.offsetHeight || 600;
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    
    const ctx = canvas.getContext('2d');
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.3)';
    ctx.lineWidth = 1;
    
    const stepX = canvas.width / 20;
    const stepY = canvas.height / 20;
    
    for (let i = 0; i <= 20; i++) {
        ctx.beginPath();
        ctx.moveTo(i * stepX, 0);
        ctx.lineTo(i * stepX, canvas.height);
        ctx.stroke();
        
        ctx.beginPath();
        ctx.moveTo(0, i * stepY);
        ctx.lineTo(canvas.width, i * stepY);
        ctx.stroke();
    }
    
    overlay.innerHTML = '';
    overlay.appendChild(canvas);
}

function toggleSnap() {
    if (!adminMode) return;
    
    snapToGrid = !snapToGrid;
    const btn = document.getElementById('snapBtn');
    btn.classList.toggle('active');
    showToast(snapToGrid ? 'Snap to grid ON' : 'Snap to grid OFF');
}

function zoomIn() {
    zoomLevel += 0.1;
    if (zoomLevel > 2) zoomLevel = 2;
    document.getElementById('campusImage').style.transform = `scale(${zoomLevel})`;
}

function zoomOut() {
    zoomLevel -= 0.1;
    if (zoomLevel < 0.5) zoomLevel = 0.5;
    document.getElementById('campusImage').style.transform = `scale(${zoomLevel})`;
}

function resetZoom() {
    zoomLevel = 1;
    document.getElementById('campusImage').style.transform = `scale(1)`;
}

function updateCoordinates(e) {
    const rect = e.target.getBoundingClientRect();
    const x = ((e.clientX - rect.left) / rect.width) * 100;
    const y = ((e.clientY - rect.top) / rect.height) * 100;
    
    const coords = document.getElementById('coordinates');
    if (coords) {
        coords.innerHTML = `X: ${Math.round(x)}%, Y: ${Math.round(y)}%`;
    }
}

function checkImage() {
    const img = document.getElementById('campusImage');
    img.onerror = function() {
        showToast('⚠️ schoolcampus.png not found!');
    };
}

function startLiveTime() {
    updateTime();
    setInterval(updateTime, 1000);
}

function updateTime() {
    const now = new Date();
    const hours = now.getHours();
    const minutes = now.getMinutes();
    const ampm = hours >= 12 ? 'pm' : 'am';
    const displayHours = hours % 12 || 12;
    const displayMinutes = minutes < 10 ? '0' + minutes : minutes;
    
    const timeElement = document.getElementById('liveTime');
    if (timeElement) {
        timeElement.innerHTML = `${displayHours}:${displayMinutes} ${ampm}`;
    }
}

function showToast(message, duration = 3000) {
    const toast = document.getElementById('toast');
    if (!toast) return;
    
    toast.innerHTML = message;
    toast.classList.add('show');
    
    setTimeout(() => {
        toast.classList.remove('show');
    }, duration);
}

function closeModal() {
    document.getElementById('addModal').classList.remove('active');
}