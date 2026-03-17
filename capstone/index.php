<?php
// index.php - Public view with TOP FACILITIES BAR, MODAL & PULSE LIGHT EFFECT & ICON NAME LABEL
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Campus Map - Navigation System</title>
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        /* Icon size classes */
        .icon-size-xs .icon-content {
            width: 24px !important;
            height: 24px !important;
        }
        .icon-size-xs .icon-content i {
            font-size: 0.9rem !important;
        }

        .icon-size-small .icon-content {
            width: 34px !important;
            height: 34px !important;
        }
        .icon-size-small .icon-content i {
            font-size: 1.3rem !important;
        }

        .icon-size-medium .icon-content {
            width: 46px !important;
            height: 46px !important;
        }
        .icon-size-medium .icon-content i {
            font-size: 1.8rem !important;
        }

        .icon-size-large .icon-content {
            width: 58px !important;
            height: 58px !important;
        }
        .icon-size-large .icon-content i {
            font-size: 2.2rem !important;
        }

        .icon-size-xlarge .icon-content {
            width: 70px !important;
            height: 70px !important;
        }
        .icon-size-xlarge .icon-content i {
            font-size: 2.6rem !important;
        }

        /* Icon marker base - FIXED POSITIONING */
        .icon-marker {
            position: absolute !important;
            transform: translate(-50%, -50%) !important;
            transition: all 0.3s ease;
            z-index: 100;
            cursor: pointer;
        }

        .icon-marker:hover {
            transform: translate(-50%, -50%) scale(1.2) !important;
            filter: drop-shadow(0 0 10px #ffd966);
            z-index: 1000;
        }

        /* Icon content styling */
        .icon-content {
            background: white !important;
            border-radius: 50% !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2) !important;
            border: 2px solid #ffd966 !important;
            cursor: pointer !important;
            position: relative !important;
        }

        /* PULSE LIGHT EFFECT */
        @keyframes pulseLight {
            0% {
                filter: drop-shadow(0 0 5px #ffd966) drop-shadow(0 0 10px #ffaa00);
                transform: translate(-50%, -50%) scale(1);
            }
            25% {
                filter: drop-shadow(0 0 15px #ffd966) drop-shadow(0 0 25px #ffaa00) drop-shadow(0 0 35px #ff5500);
                transform: translate(-50%, -50%) scale(1.1);
            }
            50% {
                filter: drop-shadow(0 0 20px #ffd966) drop-shadow(0 0 35px #ffaa00) drop-shadow(0 0 50px #ff5500);
                transform: translate(-50%, -50%) scale(1.15);
            }
            75% {
                filter: drop-shadow(0 0 15px #ffd966) drop-shadow(0 0 25px #ffaa00) drop-shadow(0 0 35px #ff5500);
                transform: translate(-50%, -50%) scale(1.1);
            }
            100% {
                filter: drop-shadow(0 0 5px #ffd966) drop-shadow(0 0 10px #ffaa00);
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .icon-pulse {
            animation: pulseLight 2s infinite ease-in-out !important;
            z-index: 1000 !important;
        }

        /* SELECTED ICON NAME LABEL - FIXED */
        .selected-icon-label {
            position: absolute !important;
            top: 100% !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            background: #2b3a67 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 20px !important;
            font-size: 0.75rem !important;
            font-weight: bold !important;
            white-space: nowrap !important;
            margin-top: 8px !important;
            border: 2px solid #ffd966 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3) !important;
            z-index: 2000 !important;
            pointer-events: none !important;
            animation: labelPopIn 0.3s ease !important;
        }

        @keyframes labelPopIn {
            from {
                opacity: 0;
                transform: translateX(-50%) scale(0.8);
            }
            to {
                opacity: 1;
                transform: translateX(-50%) scale(1);
            }
        }

        /* Adjust label position for different icon sizes */
        .icon-size-xs .selected-icon-label {
            font-size: 0.65rem !important;
            padding: 2px 8px !important;
            margin-top: 5px !important;
        }

        .icon-size-small .selected-icon-label {
            font-size: 0.7rem !important;
            padding: 3px 10px !important;
            margin-top: 6px !important;
        }

        .icon-size-large .selected-icon-label {
            font-size: 0.8rem !important;
            padding: 5px 14px !important;
            margin-top: 10px !important;
        }

        .icon-size-xlarge .selected-icon-label {
            font-size: 0.85rem !important;
            padding: 6px 16px !important;
            margin-top: 12px !important;
        }

        /* Top Facilities Bar */
        .top-facilities-bar {
            background: linear-gradient(90deg, #2b3a67, #3a4a7a);
            color: white;
            padding: 15px 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        .facilities-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .facilities-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.1rem;
            font-weight: bold;
        }

        .facilities-title i {
            color: #ffd966;
            font-size: 1.3rem;
        }

        .facilities-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .random-btn {
            background: #ffd966;
            color: #2b3a67;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
            border: none;
            font-size: 0.9rem;
        }

        .random-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px #ffd966;
        }

        .facilities-search {
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 5px 15px;
            border: 1px solid rgba(255,255,255,0.2);
            width: 300px;
        }

        .facilities-search i {
            color: #ffd966;
            margin-right: 10px;
        }

        .facilities-search input {
            background: transparent;
            border: none;
            color: white;
            padding: 8px 0;
            width: 100%;
            outline: none;
        }

        .facilities-search input::placeholder {
            color: rgba(255,255,255,0.7);
        }

        .facilities-scroll {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            max-height: 100px;
            overflow-y: auto;
            padding: 5px;
            background: rgba(0,0,0,0.2);
            border-radius: 10px;
        }

        .facilities-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .facilities-scroll::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
        }

        .facilities-scroll::-webkit-scrollbar-thumb {
            background: #ffd966;
            border-radius: 10px;
        }

        .facility-chip {
            background: rgba(255,255,255,0.15);
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .facility-chip:hover {
            background: #ffd966;
            color: #2b3a67;
            transform: translateY(-2px);
            border-color: white;
        }

        .facility-chip i {
            font-size: 0.9rem;
        }

        .facility-chip.active {
            background: #ffd966;
            color: #2b3a67;
            font-weight: bold;
            border: 2px solid white;
            box-shadow: 0 0 20px #ffd966;
            animation: chipPulse 2s infinite;
        }

        @keyframes chipPulse {
            0% { box-shadow: 0 0 5px #ffd966; }
            50% { box-shadow: 0 0 20px #ffd966; }
            100% { box-shadow: 0 0 5px #ffd966; }
        }

        /* Main Photo Display */
        .main-photo-display {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            border: 3px solid #ffd966;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .main-photo-display:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }

        .main-photo-header {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-photo-header i {
            font-size: 1.5rem;
            color: #ffd966;
        }

        .main-photo-header h3 {
            flex: 1;
            font-size: 1.1rem;
            margin: 0;
        }

        .main-photo-image {
            width: 100%;
            height: 250px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 5rem;
            position: relative;
            overflow: hidden;
        }

        .main-photo-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .main-photo-image:hover img {
            transform: scale(1.05);
        }

        .main-photo-image .no-photo {
            background: linear-gradient(135deg, #2b3a67, #1a2634);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 15px;
        }

        .main-photo-image .no-photo i {
            font-size: 5rem;
            color: #ffd966;
        }

        .main-photo-details {
            padding: 20px;
        }

        .main-photo-name {
            font-size: 1.8rem;
            font-weight: bold;
            color: #2b3a67;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-photo-name i {
            color: #ffd966;
            font-size: 2rem;
        }

        .main-photo-desc {
            color: #666;
            margin-bottom: 20px;
            line-height: 1.6;
            font-size: 0.95rem;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            border-left: 3px solid #ffd966;
        }

        /* ===== UPDATED: 2 COLUMNS LANG ===== */
        .main-photo-stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .stat-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s;
        }

        .stat-item:hover {
            background: #fff3e0;
            transform: translateX(5px);
        }

        .stat-item i {
            color: #2b3a67;
            width: 25px;
            font-size: 1.2rem;
        }

        .stat-item .stat-content {
            flex: 1;
        }

        .stat-item .label {
            font-size: 0.75rem;
            color: #666;
            margin-bottom: 2px;
        }

        .stat-item .value {
            font-weight: bold;
            color: #2b3a67;
            font-size: 0.95rem;
        }

        /* MODAL STYLES */
        .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.95);
            backdrop-filter: blur(5px);
            animation: modalFadeIn 0.3s;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            margin: auto;
            display: block;
            max-width: 90%;
            max-height: 80vh;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation: zoom 0.3s;
            border-radius: 10px;
            border: 3px solid #ffd966;
            box-shadow: 0 0 50px rgba(255,217,102,0.3);
        }

        @keyframes zoom {
            from { transform: translate(-50%, -50%) scale(0.1); opacity: 0; }
            to { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 35px;
            color: #ffd966;
            font-size: 40px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
            z-index: 10000;
        }

        .modal-close:hover {
            color: #fff;
            transform: scale(1.2);
        }

        .modal-caption {
            margin: auto;
            display: block;
            width: 80%;
            max-width: 700px;
            text-align: center;
            color: white;
            padding: 15px 0;
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(43,58,103,0.9);
            border-radius: 50px;
            border: 2px solid #ffd966;
            font-weight: bold;
        }

        .modal-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 50px;
            font-weight: bold;
            color: #ffd966;
            cursor: pointer;
            padding: 20px;
            user-select: none;
            transition: 0.3s;
            z-index: 10000;
            text-shadow: 0 0 20px rgba(255,217,102,0.5);
        }

        .modal-nav:hover {
            color: white;
            transform: translateY(-50%) scale(1.2);
        }

        .modal-prev {
            left: 20px;
        }

        .modal-next {
            right: 20px;
        }

        .modal-info {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            background: rgba(43,58,103,0.9);
            padding: 10px 20px;
            border-radius: 50px;
            border: 2px solid #ffd966;
            font-weight: bold;
            z-index: 10000;
        }

        /* Loading spinner */
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }
        
        .loading i {
            animation: spin 1s infinite linear;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        /* Control buttons */
        .control-btn {
            background: #ffd966;
            color: #2b3a67;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .control-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px #ffd966;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .facilities-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .facilities-search {
                width: 100%;
            }
            
            .modal-content {
                max-width: 95%;
            }
            
            .modal-nav {
                font-size: 30px;
                padding: 10px;
            }
            
            .modal-close {
                font-size: 30px;
                top: 10px;
                right: 20px;
            }

            /* Sa mobile, 1 column muna */
            .main-photo-stats {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-map-marked-alt"></i> SCHOOL CAMPUS MAP</h1>
            <div style="display: flex; gap: 10px;">
                <div class="public-badge"><i class="fas fa-eye"></i> PUBLIC VIEW</div>
                <a href="admin/login.php" class="public-badge" style="background:#2b3a67; text-decoration:none;">
                    <i class="fas fa-crown"></i> ADMIN LOGIN
                </a>
            </div>
        </div>
        
        <!-- TOP FACILITIES BAR -->
        <div class="top-facilities-bar">
            <div class="facilities-header">
                <div class="facilities-title">
                    <i class="fas fa-building"></i>
                    <span>FACILITIES <span id="facilityCount">0</span></span>
                </div>
                <div class="facilities-controls">
                    <button class="random-btn" onclick="selectRandomFacility()">
                        <i class="fas fa-random"></i> RANDOM
                    </button>
                    <div class="facilities-search">
                        <i class="fas fa-search"></i>
                        <input type="text" id="facilitySearch" placeholder="Search facilities..." onkeyup="filterFacilities()">
                    </div>
                </div>
            </div>
            <div class="facilities-scroll" id="facilitiesScroll">
                <span class="loading"><i class="fas fa-spinner"></i> Loading...</span>
            </div>
        </div>
        
        <div class="main-layout">
            <!-- LEFT SIDE - MAP -->
            <div class="map-section">                
                <div class="map-container" id="mapContainer">
                    <img src="school.png" id="campusImage" alt="School Campus" onerror="this.style.display='none'; document.getElementById('fallbackMap').style.display='block';">
                    
                    <!-- Fallback SVG Map -->
                    <div id="fallbackMap" style="display:none; width:100%; height:auto; background: #f0f0f0; position:relative; min-height:700px;">
                        <svg width="100%" height="700" viewBox="0 0 1200 700" style="background: linear-gradient(135deg, #87CEEB, #98FB98);">
                            <rect x="200" y="50" width="150" height="100" fill="#2b3a67" rx="10" />
                            <text x="230" y="110" fill="white" font-family="Arial" font-size="16">MAIN</text>
                            <rect x="700" y="80" width="150" height="100" fill="#2e86ab" rx="10" />
                            <text x="730" y="140" fill="white" font-family="Arial" font-size="16">GYM</text>
                            <rect x="150" y="200" width="120" height="80" fill="#f4d03f" rx="10" />
                            <text x="180" y="250" fill="black" font-family="Arial" font-size="16">LIB</text>
                            <rect x="250" y="300" width="120" height="80" fill="#5d6d7e" rx="10" />
                            <text x="280" y="350" fill="white" font-family="Arial" font-size="16">BLK A</text>
                            <rect x="750" y="300" width="120" height="80" fill="#5d6d7e" rx="10" />
                            <text x="780" y="350" fill="white" font-family="Arial" font-size="16">BLK B</text>
                            <rect x="50" y="380" width="120" height="70" fill="#f39c12" rx="10" />
                            <text x="70" y="425" fill="white" font-family="Arial" font-size="16">ADMIN</text>
                            <rect x="900" y="380" width="120" height="70" fill="#e67e22" rx="10" />
                            <text x="920" y="425" fill="white" font-family="Arial" font-size="16">CANTEEN</text>
                            <rect x="500" y="500" width="150" height="80" fill="#8e44ad" rx="10" />
                            <text x="530" y="550" fill="white" font-family="Arial" font-size="16">SCIENCE</text>
                        </svg>
                    </div>
                    
                    <!-- Icon Overlay -->
                    <div class="icon-overlay" id="iconOverlay"></div>
                </div>
                
                <div class="status-bar">
                    <div class="status-indicator"></div>
                    <span id="statusText">Public View · <span id="roomCount">0</span> facilities</span>
                </div>
            </div>
            
            <!-- RIGHT SIDE - DETAILS -->
            <div class="admin-section">
                <div class="section-title">
                    <i class="fas fa-camera"></i> FACILITY DETAILS
                </div>
                
                <div class="main-photo-display" id="mainPhotoDisplay" onclick="openModal()">
                    <div class="main-photo-header">
                        <i class="fas fa-building"></i>
                        <h3>CURRENT SELECTED</h3>
                        <i class="fas fa-expand-alt" style="margin-left: auto; font-size: 1.2rem;"></i>
                    </div>
                    <div class="main-photo-image" id="mainPhotoImage">
                        <div class="no-photo">
                            <i class="fas fa-school"></i>
                            <span>Click any facility</span>
                        </div>
                    </div>
                    <div class="main-photo-details">
                        <div class="main-photo-name" id="mainPhotoName">
                            <i class="fas fa-tag"></i>
                            Select a facility
                        </div>
                        <div class="main-photo-desc" id="mainPhotoDesc">
                            Click on any icon in the map or above to view details
                        </div>
                        
                        <!-- ===== UPDATED: 2 COLUMNS LANG, WALANG POSITION ===== -->
                        <div class="main-photo-stats" id="mainPhotoStats">
                            <div class="stat-item">
                                <i class="fas fa-clock"></i>
                                <div class="stat-content">
                                    <div class="label">Schedule</div>
                                    <div class="value" id="mainPhotoSchedule">---</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-users"></i>
                                <div class="stat-content">
                                    <div class="label">Capacity</div>
                                    <div class="value" id="mainPhotoCapacity">---</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <div class="stat-content">
                                    <div class="label">Teacher</div>
                                    <div class="value" id="mainPhotoTeacher">---</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-phone"></i>
                                <div class="stat-content">
                                    <div class="label">Contact</div>
                                    <div class="value" id="mainPhotoContact">---</div>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-envelope"></i>
                                <div class="stat-content">
                                    <div class="label">Email</div>
                                    <div class="value" id="mainPhotoEmail">---</div>
                                </div>
                            </div>
                            <!-- WALA NA ANG POSITION DITO -->
                        </div>
                    </div>
                </div>
                
                <!-- QUICK STATS -->
                <div style="display: flex; gap: 10px; margin-bottom: 20px;">
                    <div style="flex:1; background: linear-gradient(135deg, #2b3a67, #3a4a7a); color: white; padding: 15px; border-radius: 10px; text-align: center;">
                        <i class="fas fa-building" style="font-size: 1.5rem; margin-bottom: 5px;"></i>
                        <div style="font-size: 1.2rem; font-weight: bold;" id="totalFacilities">0</div>
                        <div style="font-size: 0.7rem; opacity: 0.8;">Total Facilities</div>
                    </div>
                </div>
                
                <!-- QUICK TIPS -->
                <div style="padding:15px; background:#f8f9fa; border-radius:10px; border-left: 4px solid #3498db;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
                        <i class="fas fa-info-circle" style="color: #3498db;"></i>
                        <span style="font-weight: bold;">Quick Tips</span>
                    </div>
                    <p style="font-size:0.9rem; color:#666; margin-bottom:5px;">
                        <i class="fas fa-hand-pointer"></i> Click facility to select
                    </p>
                    <p style="font-size:0.9rem; color:#666;">
                        <i class="fas fa-lightbulb"></i> Selected icon PULSES with light!
                    </p>
                    <p style="font-size:0.9rem; color:#666;">
                        <i class="fas fa-tag"></i> Name appears BELOW selected icon!
                    </p>
                </div>
            </div>
        </div>
        
        <div class="footer">
            <div><i class="far fa-copyright"></i> School Campus Map · Navigation System</div>
            <div><span><i class="fas fa-clock"></i> <span id="liveTime"></span></span></div>
        </div>
    </div>
    
    <!-- MODAL -->
    <div id="imageModal" class="modal">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <span class="modal-nav modal-prev" onclick="changeModalImage(-1)">&#10094;</span>
        <span class="modal-nav modal-next" onclick="changeModalImage(1)">&#10095;</span>
        <div class="modal-info" id="modalInfo"></div>
        <img class="modal-content" id="modalImage">
        <div class="modal-caption" id="modalCaption"></div>
    </div>
    
    <div class="toast" id="toast"></div>
    
    <script>
        // Global variables
        const adminMode = false;
        let rooms = [];
        let selectedRoomId = null;
        let currentModalIndex = 0;
        
        // Icon colors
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
            'futbol': '#27ae60',
            'tree': '#16a085',
            'car': '#7f8c8d',
            'map-signs': '#3498db'
        };
        
        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadRooms();
            startLiveTime();
            checkImage();
            
            document.addEventListener('keydown', function(e) {
                if (document.getElementById('imageModal').style.display === 'flex') {
                    if (e.key === 'ArrowLeft') changeModalImage(-1);
                    if (e.key === 'ArrowRight') changeModalImage(1);
                    if (e.key === 'Escape') closeModal();
                }
            });
        });
        
        // Load rooms
        function loadRooms() {
            fetch('api/get_rooms.php')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        rooms = data.data;
                        renderIcons();
                        updateFacilitiesBar();
                        updateCounts();
                        document.getElementById('totalFacilities').textContent = rooms.length;
                        document.getElementById('facilityCount').textContent = rooms.length;
                        
                        if (rooms.length > 0) {
                            showRoomInfo(rooms[0].id);
                        }
                        
                        showToast(`Loaded ${rooms.length} facilities`);
                    } else {
                        showToast('Error loading facilities');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Error loading facilities');
                });
        }
        
        // Update facilities bar
        function updateFacilitiesBar() {
            const scrollDiv = document.getElementById('facilitiesScroll');
            if (!scrollDiv) return;
            
            if (!rooms || rooms.length === 0) {
                scrollDiv.innerHTML = '<span class="loading"><i class="fas fa-spinner"></i> No facilities</span>';
                return;
            }
            
            scrollDiv.innerHTML = '';
            
            rooms.forEach(room => {
                const chip = document.createElement('span');
                chip.className = `facility-chip ${selectedRoomId === room.id ? 'active' : ''}`;
                chip.setAttribute('onclick', `showRoomInfo(${room.id})`);
                chip.innerHTML = `
                    <i class="fas fa-${room.icon_type}" style="color: ${iconColors[room.icon_type] || '#ffd966'};"></i>
                    <span>${room.name}</span>
                `;
                scrollDiv.appendChild(chip);
            });
        }
        
        // Filter facilities
        function filterFacilities() {
            const searchTerm = document.getElementById('facilitySearch').value.toLowerCase();
            const chips = document.querySelectorAll('.facility-chip');
            
            chips.forEach(chip => {
                const text = chip.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    chip.style.display = 'flex';
                } else {
                    chip.style.display = 'none';
                }
            });
        }
        
        // Show room info
        function showRoomInfo(id) {
            const room = rooms.find(r => r.id === id);
            if (!room) return;
            
            if (selectedRoomId) {
                const prevIcon = document.querySelector(`.icon-marker[data-id="${selectedRoomId}"]`);
                if (prevIcon) {
                    prevIcon.classList.remove('icon-pulse');
                }
            }
            
            selectedRoomId = id;
            
            document.getElementById('mainPhotoName').innerHTML = `<i class="fas fa-tag"></i> ${room.name}`;
            document.getElementById('mainPhotoDesc').textContent = room.description || 'No description available';
            document.getElementById('mainPhotoSchedule').textContent = room.schedule || 'N/A';
            document.getElementById('mainPhotoCapacity').textContent = room.capacity ? room.capacity + ' persons' : 'N/A';
            document.getElementById('mainPhotoTeacher').textContent = room.teacher || 'N/A';
            document.getElementById('mainPhotoContact').textContent = room.contact || 'N/A';
            document.getElementById('mainPhotoEmail').textContent = room.email || 'N/A';
            // WALA NA ANG POSITION DITO
            
            const photoDiv = document.getElementById('mainPhotoImage');
            if (room.photo) {
                photoDiv.innerHTML = `<img src="uploads/${room.photo}" alt="${room.name}" onclick="event.stopPropagation(); openModal();">`;
            } else {
                photoDiv.innerHTML = `
                    <div class="no-photo" onclick="event.stopPropagation();">
                        <i class="fas fa-${room.icon_type}"></i>
                        <span>No photo available</span>
                    </div>
                `;
            }
            
            renderIcons();
            updateFacilitiesBar();
        }
        
        // Modal functions
        function openModal() {
            const room = rooms.find(r => r.id === selectedRoomId);
            if (!room || !room.photo) {
                showToast('No photo available for this facility');
                return;
            }
            
            currentModalIndex = rooms.findIndex(r => r.id === selectedRoomId);
            if (currentModalIndex === -1) currentModalIndex = 0;
            
            updateModalImage();
            document.getElementById('imageModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }
        
        function changeModalImage(direction) {
            currentModalIndex += direction;
            
            if (currentModalIndex < 0) currentModalIndex = rooms.length - 1;
            if (currentModalIndex >= rooms.length) currentModalIndex = 0;
            
            const room = rooms[currentModalIndex];
            if (room) {
                showRoomInfo(room.id);
                updateModalImage();
            }
        }
        
        function updateModalImage() {
            const room = rooms[currentModalIndex];
            if (!room) return;
            
            const modalImg = document.getElementById('modalImage');
            const modalCaption = document.getElementById('modalCaption');
            const modalInfo = document.getElementById('modalInfo');
            
            if (room.photo) {
                modalImg.src = `uploads/${room.photo}`;
                modalImg.style.display = 'block';
                modalCaption.innerHTML = `${room.name} - ${room.description || 'No description'}`;
                modalInfo.innerHTML = `${currentModalIndex + 1} / ${rooms.length} • ${room.name}`;
            } else {
                modalImg.src = '';
                modalImg.style.display = 'none';
                modalCaption.innerHTML = `${room.name} - No photo available`;
                modalInfo.innerHTML = `${currentModalIndex + 1} / ${rooms.length} • ${room.name}`;
            }
        }
        
        // Select random facility
        function selectRandomFacility() {
            if (rooms.length === 0) return;
            const randomIndex = Math.floor(Math.random() * rooms.length);
            showRoomInfo(rooms[randomIndex].id);
            showToast(`🎲 Selected: ${rooms[randomIndex].name}`);
        }
        
        // Render icons with name label - FIXED VERSION
        function renderIcons() {
            const overlay = document.getElementById('iconOverlay');
            if (!overlay) return;
            
            overlay.innerHTML = '';
            
            rooms.forEach(room => {
                const x = room.position_x || 50;
                const y = room.position_y || 50;
                const iconSize = room.icon_size || 'medium';
                
                let sizeClass = '';
                let iconFontSize = '1.8rem';
                let containerSize = '46px';
                
                switch(iconSize) {
                    case 'xs':
                        sizeClass = 'icon-size-xs';
                        containerSize = '24px';
                        iconFontSize = '0.9rem';
                        break;
                    case 'small':
                        sizeClass = 'icon-size-small';
                        containerSize = '34px';
                        iconFontSize = '1.3rem';
                        break;
                    case 'medium':
                        sizeClass = 'icon-size-medium';
                        containerSize = '46px';
                        iconFontSize = '1.8rem';
                        break;
                    case 'large':
                        sizeClass = 'icon-size-large';
                        containerSize = '58px';
                        iconFontSize = '2.2rem';
                        break;
                    case 'xlarge':
                        sizeClass = 'icon-size-xlarge';
                        containerSize = '70px';
                        iconFontSize = '2.6rem';
                        break;
                }
                
                const marker = document.createElement('div');
                marker.className = `icon-marker ${sizeClass} ${selectedRoomId === room.id ? 'icon-pulse' : ''}`;
                marker.style.left = x + '%';
                marker.style.top = y + '%';
                marker.setAttribute('data-id', room.id);
                marker.setAttribute('data-name', room.name);
                
                // Icon content
                const iconContent = document.createElement('div');
                iconContent.className = 'icon-content';
                iconContent.setAttribute('onclick', `showRoomInfo(${room.id})`);
                iconContent.style.width = containerSize;
                iconContent.style.height = containerSize;
                
                iconContent.innerHTML = `
                    <i class="fas fa-${room.icon_type}" style="color: ${iconColors[room.icon_type] || '#2b3a67'}; font-size: ${iconFontSize};"></i>
                `;
                
                marker.appendChild(iconContent);
                
                // Add name label if this is the selected icon
                if (selectedRoomId === room.id) {
                    const label = document.createElement('div');
                    label.className = 'selected-icon-label';
                    label.textContent = room.name;
                    marker.appendChild(label);
                }
                
                overlay.appendChild(marker);
            });
            
            updateCounts();
        }
        
        function updateCounts() {
            const roomCount = document.getElementById('roomCount');
            if (roomCount) roomCount.innerHTML = rooms.length;
        }
        
        function checkImage() {
            const img = document.getElementById('campusImage');
            if (img) {
                img.onerror = function() {
                    this.style.display = 'none';
                    const fallback = document.getElementById('fallbackMap');
                    if (fallback) fallback.style.display = 'block';
                };
            }
        }
        
        function startLiveTime() {
            updateTime();
            setInterval(updateTime, 1000);
        }
        
        function updateTime() {
            const now = new Date();
            const hours = now.getHours();
            const minutes = now.getMinutes();
            const seconds = now.getSeconds();
            const ampm = hours >= 12 ? 'pm' : 'am';
            const displayHours = hours % 12 || 12;
            const displayMinutes = minutes < 10 ? '0' + minutes : minutes;
            const displaySeconds = seconds < 10 ? '0' + seconds : seconds;
            
            const timeElement = document.getElementById('liveTime');
            if (timeElement) {
                timeElement.innerHTML = `${displayHours}:${displayMinutes}:${displaySeconds} ${ampm}`;
            }
        }
        
        function showToast(message) {
            const toast = document.getElementById('toast');
            toast.innerHTML = message;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    </script>
</body>
</html>