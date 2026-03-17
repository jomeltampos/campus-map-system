// assets/icon-info.js
// Icon Information Modal Module

const IconInfo = {
    currentIcon: null,
    
    show(iconId) {
        fetch(`api/get_icon_info.php?id=${iconId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.renderModal(data.data);
                }
            });
    },
    
    renderModal(info) {
        const isAdmin = typeof adminMode !== 'undefined' && adminMode;
        
        const html = `
            <div class="modal" id="infoModal" style="display: flex;">
                <div class="modal-content" style="width: 500px; max-width: 90%;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
                        <h3 style="color:#2b3a67; margin:0;">
                            <i class="fas fa-info-circle"></i> ${info.info_title}
                        </h3>
                        <button onclick="IconInfo.closeModal()" style="background:none; border:none; font-size:24px; cursor:pointer;">&times;</button>
                    </div>
                    
                    ${isAdmin ? `
                        <div style="background:#f0f8ff; padding:15px; border-radius:10px; margin-bottom:20px;">
                            <p><i class="fas fa-edit"></i> <strong>Edit Mode</strong> - You can edit this information</p>
                        </div>
                    ` : ''}
                    
                    <div id="infoDisplay">
                        <div style="margin-bottom:15px;">
                            <strong>Description:</strong>
                            <p style="margin-top:5px; color:#666;">${info.info_description || 'No description'}</p>
                        </div>
                        
                        <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin:15px 0;">
                            <div>
                                <strong>Contact:</strong>
                                <p>${info.contact_number || 'N/A'}</p>
                            </div>
                            <div>
                                <strong>Hours:</strong>
                                <p>${info.opening_hours || 'N/A'}</p>
                            </div>
                        </div>
                        
                        ${info.email ? `
                            <div style="margin-bottom:10px;">
                                <strong>Email:</strong>
                                <p>${info.email}</p>
                            </div>
                        ` : ''}
                        
                        ${info.website ? `
                            <div style="margin-bottom:10px;">
                                <strong>Website:</strong>
                                <p><a href="${info.website}" target="_blank">${info.website}</a></p>
                            </div>
                        ` : ''}
                    </div>
                    
                    ${isAdmin ? `
                        <div id="infoEdit" style="display:none;">
                            <input type="hidden" id="editIconId" value="${info.icon_id}">
                            
                            <div style="margin-bottom:15px;">
                                <label>Title:</label>
                                <input type="text" id="editTitle" value="${info.info_title}" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">
                            </div>
                            
                            <div style="margin-bottom:15px;">
                                <label>Description:</label>
                                <textarea id="editDescription" rows="3" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">${info.info_description || ''}</textarea>
                            </div>
                            
                            <div style="margin-bottom:15px;">
                                <label>Contact Number:</label>
                                <input type="text" id="editContact" value="${info.contact_number || ''}" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">
                            </div>
                            
                            <div style="margin-bottom:15px;">
                                <label>Email:</label>
                                <input type="email" id="editEmail" value="${info.email || ''}" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">
                            </div>
                            
                            <div style="margin-bottom:15px;">
                                <label>Website:</label>
                                <input type="url" id="editWebsite" value="${info.website || ''}" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">
                            </div>
                            
                            <div style="margin-bottom:15px;">
                                <label>Opening Hours:</label>
                                <input type="text" id="editHours" value="${info.opening_hours || ''}" placeholder="e.g., 8:00 AM - 5:00 PM" style="width:100%; padding:10px; border:2px solid #dee2e6; border-radius:10px;">
                            </div>
                        </div>
                        
                        <div class="modal-buttons" style="margin-top:20px;">
                            <button class="action-btn warning" id="editBtn" onclick="IconInfo.toggleEdit()">
                                <i class="fas fa-edit"></i> EDIT
                            </button>
                            <button class="action-btn success" id="saveBtn" style="display:none;" onclick="IconInfo.saveInfo()">
                                <i class="fas fa-save"></i> SAVE
                            </button>
                            <button class="action-btn danger" id="cancelBtn" style="display:none;" onclick="IconInfo.toggleEdit()">
                                <i class="fas fa-times"></i> CANCEL
                            </button>
                            <button class="action-btn primary" onclick="IconInfo.closeModal()">
                                <i class="fas fa-times"></i> CLOSE
                            </button>
                        </div>
                    ` : `
                        <div class="modal-buttons" style="margin-top:20px;">
                            <button class="action-btn primary" onclick="IconInfo.closeModal()">CLOSE</button>
                        </div>
                    `}
                </div>
            </div>
        `;
        
        const modalContainer = document.createElement('div');
        modalContainer.innerHTML = html;
        document.body.appendChild(modalContainer);
    },
    
    toggleEdit() {
        const display = document.getElementById('infoDisplay');
        const edit = document.getElementById('infoEdit');
        const editBtn = document.getElementById('editBtn');
        const saveBtn = document.getElementById('saveBtn');
        const cancelBtn = document.getElementById('cancelBtn');
        
        if (display.style.display !== 'none') {
            display.style.display = 'none';
            edit.style.display = 'block';
            editBtn.style.display = 'none';
            saveBtn.style.display = 'inline-flex';
            cancelBtn.style.display = 'inline-flex';
        } else {
            display.style.display = 'block';
            edit.style.display = 'none';
            editBtn.style.display = 'inline-flex';
            saveBtn.style.display = 'none';
            cancelBtn.style.display = 'none';
        }
    },
    
    saveInfo() {
        const formData = new FormData();
        formData.append('icon_id', document.getElementById('editIconId').value);
        formData.append('title', document.getElementById('editTitle').value);
        formData.append('description', document.getElementById('editDescription').value);
        formData.append('contact', document.getElementById('editContact').value);
        formData.append('email', document.getElementById('editEmail').value);
        formData.append('website', document.getElementById('editWebsite').value);
        formData.append('hours', document.getElementById('editHours').value);
        
        fetch('admin/save_icon_info.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('✅ Information saved!');
                this.closeModal();
                
                // Reload icon info
                setTimeout(() => {
                    this.show(parseInt(document.getElementById('editIconId').value));
                }, 500);
            } else {
                showToast('❌ Error: ' + data.message);
            }
        });
    },
    
    closeModal() {
        const modal = document.getElementById('infoModal');
        if (modal) modal.remove();
    }
};

// Modify the selectRoom function in script.js to show info on click
const originalSelectRoom = window.selectRoom;
window.selectRoom = function(id) {
    if (originalSelectRoom) originalSelectRoom(id);
    
    // Show info modal when icon is clicked (only in public view or if not in edit mode)
    if (typeof adminMode === 'undefined' || !adminMode) {
        IconInfo.show(id);
    }
};