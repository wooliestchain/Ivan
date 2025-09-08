<?php 
session_start();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebMapping Foncier - Mingara</title>
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        
        .logo i {
            margin-right: 0.5rem;
            color: #007bff;
        }
        
        .search-container {
            flex: 1;
            max-width: 400px;
            margin: 0 2rem;
            position: relative;
        }
        
        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            border: 2px solid #e9ecef;
            border-radius: 25px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        
        .user-controls {
            display: flex;
            gap: 1rem;
            align-items: center;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-primary {
            background: #007bff;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0056b3;
            transform: translateY(-1px);
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #1e7e34;
        }
        
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        
        .btn-warning:hover {
            background: #e0a800;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        
        .btn-info:hover {
            background: #138496;
        }
        
        .main-container {
            display: flex;
            height: calc(100vh - 80px);
        }
        
        .sidebar {
            width: 320px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 2px 0 20px rgba(0,0,0,0.1);
            overflow-y: auto;
        }
        
        .sidebar-section {
            border-bottom: 1px solid #e9ecef;
        }
        
        .section-header {
            padding: 1rem;
            background: #f8f9fa;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: background 0.3s ease;
        }
        
        .section-header:hover {
            background: #e9ecef;
        }
        
        .section-header i {
            margin-right: 0.5rem;
            color: #007bff;
        }
        
        .section-content {
            padding: 1rem;
            display: none;
        }
        
        .section-content.active {
            display: block;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #495057;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .map-container {
            flex: 1;
            position: relative;
        }
        
        #map {
            width: 100%;
            height: 100%;
        }
        
        .map-controls {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        
        .map-control-btn {
            background: white;
            border: 1px solid #ccc;
            border-radius: 4px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .map-control-btn:hover {
            background: #f8f9fa;
            transform: translateY(-1px);
        }
        
        .map-control-btn.active {
            background: #007bff;
            color: white;
        }
        
        .legend {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .legend h4 {
            margin-bottom: 0.5rem;
            color: #333;
            font-size: 1rem;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .legend-color {
            width: 20px;
            height: 15px;
            margin-right: 0.5rem;
            border: 1px solid #333;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem;
            border-radius: 8px;
            text-align: center;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e9ecef;
        }
        
        .close {
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }
        
        .close:hover {
            color: #333;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        .btn-sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.8rem;
        }
        
        .maps-grid, .documents-grid {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .map-card, .document-card {
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .map-card:hover, .document-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-color: #007bff;
        }
        
        .map-thumbnail {
            margin-bottom: 0.75rem;
        }
        
        .map-thumbnail img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        
        .document-icon {
            text-align: center;
            margin-bottom: 1rem;
        }
        
        .map-info h4, .document-info h4 {
            margin: 0 0 0.5rem 0;
            color: #333;
            font-size: 1rem;
            font-weight: 600;
        }
        
        .map-info p, .document-info p {
            margin: 0 0 0.75rem 0;
            color: #666;
            font-size: 0.85rem;
            line-height: 1.4;
        }
        
        .map-actions, .document-actions {
            display: flex;
            gap: 0.5rem;
        }
        
        .document-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        .document-meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .tools-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .tool-btn {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .tool-btn:hover {
            border-color: #007bff;
            background: #f8f9fa;
        }
        
        .tool-btn.active {
            border-color: #007bff;
            background: #e3f2fd;
        }
        
        .tool-btn i {
            font-size: 1.5rem;
            color: #007bff;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .measurement-info {
            position: absolute;
            bottom: 80px;
            left: 20px;
            background: rgba(255, 255, 255, 0.95);
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
            display: none;
        }
        
        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                height: auto;
                max-height: 300px;
            }
            
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            
            .search-container {
                margin: 0;
                max-width: none;
            }
        }
    
        .import-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .thematic-creator {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
        }
        
        .form-check-group {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .badge {
            background: #28a745;
            color: white;
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 10px;
            margin-left: 5px;
        }
    
        .geometry-section {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
        }
        
        .geometry-input-section {
            margin-top: 15px;
        }
        
        .coordinate-input {
            font-size: 0.9rem;
        }
        
        .btn-check:checked + .btn-outline-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }
        
        .btn-check:checked + .btn-outline-success {
            background-color: #198754;
            border-color: #198754;
            color: white;
        }
        
        #drawingStatus .alert {
            margin-bottom: 0;
        }
    
        
        .drawing-controls-panel {
            position: fixed;
            top: 20px;
            left: 20px;
            background: white;
            border: 2px solid #0066cc;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            z-index: 10000;
            max-width: 350px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .drawing-header {
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .drawing-header h6 {
            margin: 0;
            color: #0066cc;
            font-weight: bold;
        }
        
        .drawing-header small {
            color: #6c757d;
        }
        
        .drawing-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        
        .drawing-actions .btn {
            flex: 1;
            min-width: 80px;
        }
        
        .drawing-notification {
            animation: slideInRight 0.3s ease-out;
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .polygon-popup h6 {
            margin-bottom: 10px;
            color: #0066cc;
        }
        
        #map.drawing-mode {
            cursor: crosshair !important;
        }
        
        .documents-section {
            padding: 20px;
        }
        
        .section-header {
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }
        
        .section-header h5 {
            color: #495057;
            margin-bottom: 5px;
        }
        
        .documents-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: 1fr;
        }
        
        .document-card {
            background: white;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .document-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .document-icon {
            flex-shrink: 0;
        }
        
        .document-info {
            flex-grow: 1;
        }
        
        .document-title {
            color: #495057;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .document-description {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 10px;
            line-height: 1.4;
        }
        
        .document-meta {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .document-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex-shrink: 0;
        }
        
        .import-section {
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
        }
        
        .import-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 15px;
        }
        
        @media (max-width: 768px) {
            .document-card {
                flex-direction: column;
                text-align: center;
            }
            
            .document-actions {
                flex-direction: row;
                justify-content: center;
            }
            
            .import-actions {
                flex-direction: column;
                align-items: center;
            }
        }
        
        .document-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.8);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .document-modal-content {
            background: white;
            border-radius: 10px;
            max-width: 90vw;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }
        
        .document-modal .modal-header {
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .document-modal .modal-title {
            margin: 0;
            color: #495057;
            font-size: 1.1rem;
        }
        
        .document-modal .btn-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6c757d;
        }
        
        .document-modal .btn-close:hover {
            color: #495057;
        }
        
        .document-modal .modal-body {
            padding: 20px;
            overflow: auto;
        }
        
        .document-modal .modal-footer {
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
            padding: 15px 20px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }</style>
</head>
<body>
    <div class="header">
        <div class="logo">
            <i class="fas fa-map-marked-alt"></i>
            WebMapping Mingara
        </div>
        
        <div class="search-container">
            <i class="fas fa-search search-icon"></i>
            <input type="text" class="search-input" placeholder="Rechercher une parcelle, un propriétaire..." id="searchInput">
        </div>
        
        <div class="user-controls">
            <button class="btn btn-success" onclick="showComplaintModal()">
                <i class="fas fa-exclamation-triangle"></i>
                Déposer une réclamation
            </button>
            <button class="btn btn-primary" onclick="showAuthModal()">
                <i class="fas fa-user"></i>
                Connexion
                <a class="logout" href="logout.php">Se déconnecter</a>
            </button>
        </div>
    </div>
    
    <div class="main-container">
        <div class="sidebar">
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('layers')">
                    <span><i class="fas fa-layer-group"></i> Couches</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="layers" class="section-content active">
                    <div class="form-group">
                        <label>Fond de carte</label>
                        <select id="basemapSelect" onchange="changeBasemap()">
                            <option value="osm">OpenStreetMap</option>
                            <option value="satellite">Satellite</option>
                            <option value="terrain">Terrain</option>
                            <option value="cartodb">CartoDB Positron</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="urbatimsLayer" checked onchange="toggleUrbatimsLayer()">
                            Parcelles URBATIMS
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('filters')">
                    <span><i class="fas fa-filter"></i> Filtres</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="filters" class="section-content">
                    <div class="form-group">
                        <label>Type de document</label>
                        <select id="documentFilter" onchange="applyFilters()">
                            <option value="">Tous</option>
                            <option value="Aucun">Aucun document</option>
                            <option value="Plan de bornage">Plan de bornage</option>
                            <option value="Titre foncier">Titre foncier</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Usage du bâti</label>
                        <select id="usageFilter" onchange="applyFilters()">
                            <option value="">Tous</option>
                            <option value="Habitat">Habitat</option>
                            <option value="Commercial">Commercial</option>
                            <option value="Religieux">Religieux</option>
                            <option value="Administratif">Administratif</option>
                        </select>
                    </div>
                    <button class="btn btn-primary" onclick="resetFilters()">
                        <i class="fas fa-undo"></i> Réinitialiser
                    </button>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('tools')">
                    <span><i class="fas fa-tools"></i> Outils</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="tools" class="section-content">
                    <div class="tools-grid">
                        <div class="tool-btn" onclick="activateMeasureTool()">
                            <i class="fas fa-ruler"></i>
                            <div>Mesurer</div>
                        </div>
                        <div class="tool-btn" onclick="centerMap()">
                            <i class="fas fa-crosshairs"></i>
                            <div>Centrer</div>
                        </div>
                        <div class="tool-btn" onclick="clearMeasurements()">
                            <i class="fas fa-eraser"></i>
                            <div>Effacer</div>
                        </div>
                        <div class="tool-btn" onclick="exportMap()">
                            <i class="fas fa-camera"></i>
                            <div>Capturer</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('stats')">
                    <span><i class="fas fa-chart-bar"></i> Statistiques</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="stats" class="section-content">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-number" id="totalParcels">0</div>
                            <div class="stat-label">Parcelles</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="totalOwners">0</div>
                            <div class="stat-label">Propriétaires</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="totalHabitat">0</div>
                            <div class="stat-label">Habitat</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-number" id="totalDocuments">0</div>
                            <div class="stat-label">Documents</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('table')">
                    <span><i class="fas fa-table"></i> Table attributaire</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="table" class="section-content">
                    <button class="btn btn-primary" onclick="showAttributeTable()">
                        <i class="fas fa-table"></i> Voir la table
                    </button>
                    <button class="btn btn-success" onclick="addNewEntity()">
                        <i class="fas fa-plus"></i> Ajouter entité
                    </button>
                    <button class="btn btn-info" onclick="exportToCSV()">
                        <i class="fas fa-download"></i> Exporter CSV
                    </button>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('maps')">
                    <span><i class="fas fa-map"></i> Cartes</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="maps" class="section-content">
                    <div class="maps-grid">
                        <div class="map-card" onclick="viewMap('carte.png')">
                            <div class="map-thumbnail">
                                <img src="upload/carte.png" alt="Carte de la situation foncière des ménages" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div style="display:none; text-align:center; padding:2rem; background:#f8f9fa; border-radius:4px;">
                                    <i class="fas fa-map" style="font-size:2rem; color:#6c757d;"></i>
                                    <p style="margin-top:0.5rem; color:#6c757d;">Aperçu non disponible</p>
                                </div>
                            </div>
                            <div class="map-info">
                                <h4>Situation foncière des ménages</h4>
                                <p>Carte détaillée de la situation foncière des occupants de Mingara avec légende des bâtiments bornés et non bornés</p>
                                <div class="map-actions">
                                    <button class="btn btn-sm btn-primary" onclick="viewMap('carte.png')">
                                        <i class="fas fa-eye"></i> Voir
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="downloadMap('carte.png', 'Situation_fonciere_menages.png')">
                                        <i class="fas fa-download"></i> Télécharger
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="map-card" onclick="viewMap('Carte_ZE1.jpg')">
                            <div class="map-thumbnail">
                                <img src="upload/Carte_ZE1.jpg" alt="Situation géographique de la zone d'étude" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div style="display:none; text-align:center; padding:2rem; background:#f8f9fa; border-radius:4px;">
                                    <i class="fas fa-map" style="font-size:2rem; color:#6c757d;"></i>
                                    <p style="margin-top:0.5rem; color:#6c757d;">Aperçu non disponible</p>
                                </div>
                            </div>
                            <div class="map-info">
                                <h4>Situation géographique de la zone d'étude</h4>
                                <p>Carte de localisation ZE1 (Zone d'Étude 1) avec contexte géographique et bâtiments de la zone d'étude</p>
                                <div class="map-actions">
                                    <button class="btn btn-sm btn-primary" onclick="viewMap('Carte_ZE1.jpg')">
                                        <i class="fas fa-eye"></i> Voir
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="downloadMap('Carte_ZE1.jpg', 'Situation_geographique_ZE1.jpg')">
                                        <i class="fas fa-download"></i> Télécharger
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-section">
                <div class="section-header" onclick="toggleSection('documents')">
                    <span><i class="fas fa-file-pdf"></i> Documents</span>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div id="documents" class="section-content">
                    <div class="documents-grid">
                        <div class="document-card" onclick="viewDocument('20250806_171152.PDF')">
                            <div class="document-icon">
                                <i class="fas fa-file-pdf" style="font-size: 3rem; color: #dc3545;"></i>
                            </div>
                            <div class="document-info">
                                <h4>PROCÉDURE DE RÉGULARISATION FONCIÈRE</h4>
                                <p>Document officiel détaillant les procédures administratives pour la régularisation foncière des terrains à Mingara</p>
                                <div class="document-meta">
                                    <span class="document-type"><i class="fas fa-file-pdf"></i> PDF</span>
                                    <span class="document-date"><i class="fas fa-calendar"></i> 06/08/2025</span>
                                </div>
                                <div class="document-actions">
                                    <button class="btn btn-sm btn-primary" onclick="viewDocument('20250806_171152.PDF')">
                                        <i class="fas fa-eye"></i> Consulter
                                    </button>
                                    <button class="btn btn-sm btn-success" onclick="downloadDocument('20250806_171152.PDF', 'Procedure_Regularisation_Fonciere.pdf')">
                                        <i class="fas fa-download"></i> Télécharger
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="map-container">
            <div id="map"></div>
            
            <div class="map-controls">
                <div class="map-control-btn" onclick="centerMap()" title="Centrer la carte">
                    <i class="fas fa-crosshairs"></i>
                </div>
                <div class="map-control-btn" onclick="activateMeasureTool()" title="Outil de mesure" id="measureBtn">
                    <i class="fas fa-ruler"></i>
                </div>
                <div class="map-control-btn" onclick="clearMeasurements()" title="Effacer les mesures">
                    <i class="fas fa-eraser"></i>
                </div>
            </div>
            
            <div class="legend">
                <h4><i class="fas fa-list"></i> Légende</h4>
                <div class="legend-item">
                    <div class="legend-color" style="background: #90EE90;"></div>
                    <span>Aucun document</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #FFB6C1;"></div>
                    <span>Plan de bornage</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #87CEEB;"></div>
                    <span>Non défini</span>
                </div>
            </div>
            
            <div class="measurement-info" id="measurementInfo">
                <h4><i class="fas fa-ruler"></i> Mesures</h4>
                <div id="measurementResults"></div>
            </div>
        </div>
    </div>
    
    <!-- Modal de réclamation -->
    <div id="complaintModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Déposer une réclamation</h2>
                <span class="close" onclick="closeComplaintModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Adresse e-mail</label>
                    <input type="email" id="complaintEmail" placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label>Motif de la réclamation</label>
                    <input type="text" id="complaintSubject" placeholder="Objet de votre réclamation">
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea id="complaintMessage" rows="5" placeholder="Décrivez votre réclamation..."></textarea>
                </div>
                <button class="btn btn-primary" onclick="submitComplaint()">
                    <i class="fas fa-paper-plane"></i> Envoyer
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal d'authentification -->
    <div id="authModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Connexion</h2>
                <span class="close" onclick="closeAuthModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="loginEmail" placeholder="admin@mingara.com">
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" id="loginPassword" placeholder="admin123">
                </div>
                <button class="btn btn-primary" onclick="login()">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
                <p style="margin-top: 1rem; font-size: 0.9rem; color: #666;">
                    Compte test : admin@mingara.com / admin123
                </p>
            </div>
        </div>
    </div>
    
    <!-- Modal de table attributaire -->
    <div id="attributeTableModal" class="modal">
        <div class="modal-content" style="max-width: 95%; max-height: 95%;">
            <div class="modal-header">
                <h2>Table attributaire - Données URBATIMS</h2>
                <span class="close" onclick="closeAttributeTable()">&times;</span>
            </div>
            <div class="modal-body">
                <div style="margin-bottom: 1rem;">
                    <input type="text" id="tableSearch" placeholder="Rechercher..." style="padding: 0.5rem; width: 300px; margin-right: 1rem;" onkeyup="filterTable()">
                    <button class="btn btn-success" onclick="addNewEntity()">
                        <i class="fas fa-plus"></i> Ajouter entité
                    </button>
                    <button class="btn btn-info" onclick="exportToCSV()">
                        <i class="fas fa-download"></i> Exporter CSV
                    </button>
                </div>
                <div id="attributeTableContent"></div>
            </div>
        </div>
    </div>
    
    <!-- Modal d'ajout d'entité -->
    <div id="addEntityModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Ajouter une nouvelle entité</h2>
                <span class="close" onclick="closeAddEntityModal()">&times;</span>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nom du propriétaire</label>
                    <input type="text" id="newEntityName" placeholder="Nom du propriétaire">
                </div>
                <div class="form-group">
                    <label>Type de document</label>
                    <select id="newEntityDocument">
                        <option value="Aucun">Aucun document</option>
                        <option value="Plan de bornage">Plan de bornage</option>
                        <option value="Titre foncier">Titre foncier</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Usage du bâti</label>
                    <select id="newEntityUsage">
                        <option value="Habitat">Habitat</option>
                        <option value="Commercial">Commercial</option>
                        <option value="Religieux">Religieux</option>
                        <option value="Administratif">Administratif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Type de bâti</label>
                    <input type="text" id="newEntityType" placeholder="Type de bâti">
                </div>
                <div class="form-group">
                    <label>État du bâti</label>
                    <select id="newEntityState">
                        <option value="Bon">Bon</option>
                        <option value="Moyen">Moyen</option>
                        <option value="Dégradé">Dégradé</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Superficie (m²)</label>
                    <input type="number" id="newEntityArea" placeholder="Superficie en m²">
                </div>
                <button class="btn btn-primary" onclick="saveNewEntity()">
                    <i class="fas fa-save"></i> Sauvegarder
                </button>
            </div>
        </div>
    </div>
    
    <!-- Modal de visualisation des cartes -->
    <div id="mapViewerModal" class="modal">
        <div class="modal-content" style="max-width: 95%; max-height: 95%;">
            <div class="modal-header">
                <h3 id="mapViewerTitle">Visualisation de la carte</h3>
                <span class="close" onclick="closeMapViewer()">&times;</span>
            </div>
            <div class="modal-body">
                <img id="mapViewerImage" style="max-width: 100%; max-height: 80vh; object-fit: contain; display: block; margin: 0 auto;" src="" alt="Carte">
            </div>
        </div>
    </div>
    
    <!-- Modal de visualisation des documents -->
    <div id="documentViewerModal" class="modal">
        <div class="modal-content" style="max-width: 95%; max-height: 95%; display: flex; flex-direction: column;">
            <div class="modal-header">
                <h3 id="documentViewerTitle">PROCÉDURE DE RÉGULARISATION FONCIÈRE</h3>
                <span class="close" onclick="closeDocumentViewer()">&times;</span>
            </div>
            <div class="modal-body" style="flex: 1; overflow: hidden;">
                <iframe id="documentViewerIframe" style="width: 100%; height: 100%; border: none;" src=""></iframe>
            </div>
        </div>
    </div>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js">
        // Fonctions d'importation
        function importDocument() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert('Document "' + file.name + '" importé avec succès!');
                    addDocumentToList(file);
                }
            };
            input.click();
        }
        
        function importMap() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.jpg,.jpeg,.png,.pdf,.tiff';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert('Carte "' + file.name + '" importée avec succès!');
                }
            };
            input.click();
        }
        
        function addDocumentToList(file) {
            const documentsContent = document.getElementById('documentsContent');
            const newDoc = document.createElement('div');
            newDoc.className = 'document-card';
            newDoc.innerHTML = '<div class="document-icon"><i class="fas fa-file" style="color: #007bff; font-size: 2rem;"></i></div><div class="document-info"><h4>' + file.name + '</h4><p>Document importé</p><div class="document-meta"><span class="document-type">' + file.type + '</span><span class="document-date">' + new Date().toLocaleDateString() + '</span></div></div><div class="document-actions"><button class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Consulter</button><button class="btn btn-success btn-sm"><i class="fas fa-download"></i> Télécharger</button></div>';
            documentsContent.appendChild(newDoc);
        }
        
        // Fonctions de cartes thématiques
        function previewThematicMap() {
            const title = document.getElementById('mapTitle').value || 'Carte thématique';
            const theme = document.getElementById('mapTheme').value;
            const format = document.getElementById('mapFormat').value;
            
            const modal = document.createElement('div');
            modal.className = 'modal fade show';
            modal.style.display = 'block';
            modal.style.backgroundColor = 'rgba(0,0,0,0.8)';
            modal.innerHTML = '<div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Aperçu - ' + title + '</h5><button type="button" class="btn-close" onclick="this.closest(\'.modal\').remove()"></button></div><div class="modal-body"><div style="background: white; padding: 20px; border: 1px solid #ddd;"><h3 style="text-align: center; margin-bottom: 20px;">' + title + '</h3><div style="height: 400px; background: #f8f9fa; border: 2px dashed #dee2e6; display: flex; align-items: center; justify-content: center;"><div style="text-align: center;"><i class="fas fa-map" style="font-size: 3rem; color: #6c757d; margin-bottom: 10px;"></i><p style="color: #6c757d;">Aperçu de la carte thématique</p><p style="color: #6c757d;">Thème: ' + getThemeLabel(theme) + '</p><p style="color: #6c757d;">Format: ' + format + '</p></div></div></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="this.closest(\'.modal\').remove()">Fermer</button><button type="button" class="btn btn-success" onclick="exportThematicMap(); this.closest(\'.modal\').remove();">Exporter</button></div></div></div>';
            document.body.appendChild(modal);
        }
        
        function exportThematicMap() {
            const title = document.getElementById('mapTitle').value || 'Carte thématique';
            const format = document.getElementById('mapFormat').value;
            const theme = document.getElementById('mapTheme').value;
            
            alert('Carte thématique "' + title + '" exportée en ' + format + '!');
        }
        
        function getThemeLabel(theme) {
            const themes = {
                'type_document': 'Type de document',
                'usage_bati': 'Usage du bâti',
                'etat_bati': 'État du bâti',
                'proprietaire': 'Propriétaire'
            };
            return themes[theme] || theme;
        }
    
        
        // Variables globales pour le workflow de dessin
        let drawingWorkflow = {
            isActive: false,
            currentPoints: [],
            drawingLayer: null,
            tempEntityData: null,
            originalTab: null,
            markers: []
        };
        
        // Fonction pour commencer le dessin
        function startDrawing() {
            console.log('Début du workflow de dessin');
            
            // Récupérer les données du formulaire
            const proprietaire = document.getElementById('newProprietaire').value.trim();
            const typeDocument = document.getElementById('newTypeDocument').value;
            const usageBati = document.getElementById('newUsageBati').value;
            const etatBati = document.getElementById('newEtatBati').value;
            const nombreBornes = parseInt(document.getElementById('nombreBornes').value) || 4;
            
            // Validation
            if (!proprietaire) {
                alert('Veuillez saisir le nom du propriétaire avant de dessiner');
                return;
            }
            
            // Sauvegarder les données
            drawingWorkflow.tempEntityData = {
                proprietaire: proprietaire,
                typeDocument: typeDocument,
                usageBati: usageBati,
                etatBati: etatBati,
                nombreBornes: nombreBornes
            };
            
            // Sauvegarder l'onglet actuel
            drawingWorkflow.originalTab = 'attributeTable';
            
            // Fermer le modal
            const modal = document.querySelector('.modal');
            if (modal) {
                modal.style.display = 'none';
            }
            
            // Fermer tous les onglets pour afficher la carte
            closeAllTabsForDrawing();
            
            // Activer le mode dessin
            activateDrawingMode();
        }
        
        function closeAllTabsForDrawing() {
            // Fermer tous les onglets
            document.querySelectorAll('.tab-nav-item').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
            });
            
            // S'assurer que la carte est visible
            const mapContainer = document.getElementById('map');
            if (mapContainer) {
                mapContainer.style.display = 'block';
                mapContainer.style.zIndex = '1000';
            }
        }
        
        function activateDrawingMode() {
            console.log('Activation du mode dessin');
            drawingWorkflow.isActive = true;
            drawingWorkflow.currentPoints = [];
            drawingWorkflow.markers = [];
            
            // Créer le layer de dessin
            if (drawingWorkflow.drawingLayer) {
                map.removeLayer(drawingWorkflow.drawingLayer);
            }
            drawingWorkflow.drawingLayer = L.layerGroup().addTo(map);
            
            // Créer les contrôles de dessin
            createDrawingControls();
            
            // Activer les événements de clic sur la carte
            map.on('click', onMapClickForDrawing);
            
            // Changer le curseur
            document.getElementById('map').style.cursor = 'crosshair';
            
            // Afficher notification
            showDrawingNotification();
        }
        
        function createDrawingControls() {
            // Supprimer les contrôles existants
            const existingControls = document.getElementById('drawingControls');
            if (existingControls) {
                existingControls.remove();
            }
            
            // Créer le panneau de contrôles
            const controlsPanel = document.createElement('div');
            controlsPanel.id = 'drawingControls';
            controlsPanel.innerHTML = `
                <div class="drawing-controls-panel">
                    <div class="drawing-header">
                        <h6><i class="fas fa-pencil-alt"></i> Mode Dessin - ${drawingWorkflow.tempEntityData.proprietaire}</h6>
                        <small>Cliquez sur la carte pour placer les bornes</small>
                    </div>
                    <div class="drawing-status" id="drawingStatus">
                        <div class="alert alert-info">
                            <i class="fas fa-mouse-pointer"></i>
                            Cliquez sur la carte pour placer les bornes de la parcelle.
                            <br><strong>Bornes attendues :</strong> ${drawingWorkflow.tempEntityData.nombreBornes}
                            <br><strong>Bornes placées :</strong> <span id="bornesCount">0</span>
                        </div>
                    </div>
                    <div class="drawing-actions">
                        <button class="btn btn-success btn-sm" onclick="finishDrawingAndReturn()" id="finishBtn" disabled>
                            <i class="fas fa-check"></i> Terminer et Enregistrer
                        </button>
                        <button class="btn btn-warning btn-sm" onclick="clearDrawing()">
                            <i class="fas fa-eraser"></i> Effacer
                        </button>
                        <button class="btn btn-secondary btn-sm" onclick="cancelDrawing()">
                            <i class="fas fa-times"></i> Annuler
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(controlsPanel);
        }
        
        function onMapClickForDrawing(e) {
            if (!drawingWorkflow.isActive) return;
            
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Ajouter le point
            drawingWorkflow.currentPoints.push([lat, lng]);
            
            // Créer un marqueur pour la borne
            const marker = L.circleMarker([lat, lng], {
                radius: 8,
                fillColor: '#ff4444',
                color: '#ffffff',
                weight: 3,
                opacity: 1,
                fillOpacity: 0.9
            }).addTo(drawingWorkflow.drawingLayer);
            
            marker.bindPopup(`<strong>Borne ${drawingWorkflow.currentPoints.length}</strong><br>Lat: ${lat.toFixed(6)}<br>Lng: ${lng.toFixed(6)}`);
            drawingWorkflow.markers.push(marker);
            
            // Dessiner les lignes entre les points
            if (drawingWorkflow.currentPoints.length > 1) {
                const polyline = L.polyline(drawingWorkflow.currentPoints, {
                    color: '#0066cc',
                    weight: 3,
                    opacity: 0.8,
                    dashArray: '5, 5'
                }).addTo(drawingWorkflow.drawingLayer);
            }
            
            // Mettre à jour le statut
            updateDrawingStatus();
            
            // Activer le bouton "Terminer" si on a au moins 3 points
            if (drawingWorkflow.currentPoints.length >= 3) {
                document.getElementById('finishBtn').disabled = false;
            }
        }
        
        function updateDrawingStatus() {
            const countElement = document.getElementById('bornesCount');
            if (countElement) {
                countElement.textContent = drawingWorkflow.currentPoints.length;
            }
            
            const statusDiv = document.getElementById('drawingStatus');
            const currentCount = drawingWorkflow.currentPoints.length;
            const expectedCount = drawingWorkflow.tempEntityData.nombreBornes;
            
            let statusHtml = '';
            
            if (currentCount === 0) {
                statusHtml = `
                    <div class="alert alert-info">
                        <i class="fas fa-mouse-pointer"></i>
                        Cliquez sur la carte pour placer les bornes de la parcelle.
                        <br><strong>Bornes attendues :</strong> ${expectedCount}
                        <br><strong>Bornes placées :</strong> ${currentCount}
                    </div>
                `;
            } else if (currentCount < 3) {
                statusHtml = `
                    <div class="alert alert-warning">
                        <i class="fas fa-pencil-alt"></i>
                        Continuez à placer les bornes. Minimum 3 bornes requis.
                        <br><strong>Bornes attendues :</strong> ${expectedCount}
                        <br><strong>Bornes placées :</strong> ${currentCount}
                    </div>
                `;
            } else if (currentCount < expectedCount) {
                statusHtml = `
                    <div class="alert alert-primary">
                        <i class="fas fa-check-circle"></i>
                        Vous pouvez terminer maintenant ou continuer à ajouter des bornes.
                        <br><strong>Bornes attendues :</strong> ${expectedCount}
                        <br><strong>Bornes placées :</strong> ${currentCount}
                    </div>
                `;
            } else {
                statusHtml = `
                    <div class="alert alert-success">
                        <i class="fas fa-star"></i>
                        Nombre de bornes atteint ! Vous pouvez terminer et enregistrer.
                        <br><strong>Bornes attendues :</strong> ${expectedCount}
                        <br><strong>Bornes placées :</strong> ${currentCount}
                    </div>
                `;
            }
            
            statusDiv.innerHTML = statusHtml;
        }
        
        function finishDrawingAndReturn() {
            if (drawingWorkflow.currentPoints.length < 3) {
                alert('Il faut au moins 3 bornes pour former un polygone');
                return;
            }
            
            // Créer le polygone final
            const polygonColor = getColorByDocumentType(drawingWorkflow.tempEntityData.typeDocument);
            const polygon = L.polygon(drawingWorkflow.currentPoints, {
                color: polygonColor,
                weight: 3,
                opacity: 1,
                fillColor: polygonColor,
                fillOpacity: 0.3
            });
            
            // Nettoyer le layer de dessin temporaire
            if (drawingWorkflow.drawingLayer) {
                map.removeLayer(drawingWorkflow.drawingLayer);
            }
            
            // Ajouter le polygone final à la couche URBATIMS
            if (window.urbatimsLayer) {
                polygon.addTo(window.urbatimsLayer);
                
                // Ajouter popup au polygone
                const popupContent = `
                    <div class="polygon-popup">
                        <h6><i class="fas fa-home"></i> ${drawingWorkflow.tempEntityData.proprietaire}</h6>
                        <strong>Type de document:</strong> ${drawingWorkflow.tempEntityData.typeDocument}<br>
                        <strong>Usage:</strong> ${drawingWorkflow.tempEntityData.usageBati}<br>
                        <strong>État:</strong> ${drawingWorkflow.tempEntityData.etatBati}<br>
                        <strong>Bornes:</strong> ${drawingWorkflow.currentPoints.length}<br>
                        <strong>Surface:</strong> ${calculatePolygonArea(polygon)} m²
                    </div>
                `;
                polygon.bindPopup(popupContent);
            }
            
            // Nettoyer le mode dessin
            cleanupDrawingMode();
            
            // Retourner à l'onglet Table attributaire
            returnToAttributeTable();
            
            // Afficher confirmation
            alert(`Nouvelle parcelle "${drawingWorkflow.tempEntityData.proprietaire}" créée avec succès !\nBornes: ${drawingWorkflow.currentPoints.length}\nSurface: ${calculatePolygonArea(polygon)} m²`);
        }
        
        function getColorByDocumentType(typeDocument) {
            switch(typeDocument) {
                case 'Plan de bornage': return '#ffc107';
                case 'Titre foncier': return '#dc3545';
                default: return '#28a745';
            }
        }
        
        function calculatePolygonArea(polygon) {
            if (!polygon) return 0;
            
            // Calcul approximatif de la surface
            const bounds = polygon.getBounds();
            const area = (bounds.getNorth() - bounds.getSouth()) * 
                        (bounds.getEast() - bounds.getWest()) * 111000 * 111000;
            return Math.round(area);
        }
        
        function clearDrawing() {
            if (drawingWorkflow.currentPoints.length > 0) {
                if (!confirm('Êtes-vous sûr de vouloir effacer le dessin actuel ?')) {
                    return;
                }
            }
            
            // Nettoyer le layer de dessin
            if (drawingWorkflow.drawingLayer) {
                drawingWorkflow.drawingLayer.clearLayers();
            }
            
            // Réinitialiser les variables
            drawingWorkflow.currentPoints = [];
            drawingWorkflow.markers = [];
            
            // Mettre à jour le statut
            updateDrawingStatus();
            
            // Désactiver le bouton terminer
            document.getElementById('finishBtn').disabled = true;
        }
        
        function cancelDrawing() {
            if (drawingWorkflow.currentPoints.length > 0) {
                if (!confirm('Êtes-vous sûr de vouloir annuler ? Le dessin sera perdu.')) {
                    return;
                }
            }
            
            cleanupDrawingMode();
            returnToAttributeTable();
        }
        
        function cleanupDrawingMode() {
            // Désactiver le mode dessin
            drawingWorkflow.isActive = false;
            
            // Supprimer les événements
            map.off('click', onMapClickForDrawing);
            
            // Nettoyer le layer de dessin
            if (drawingWorkflow.drawingLayer) {
                map.removeLayer(drawingWorkflow.drawingLayer);
                drawingWorkflow.drawingLayer = null;
            }
            
            // Supprimer les contrôles
            const controls = document.getElementById('drawingControls');
            if (controls) {
                controls.remove();
            }
            
            // Restaurer le curseur
            document.getElementById('map').style.cursor = '';
            document.getElementById('map').style.zIndex = '';
            
            // Réinitialiser les variables
            drawingWorkflow.currentPoints = [];
            drawingWorkflow.markers = [];
            drawingWorkflow.tempEntityData = null;
        }
        
        function returnToAttributeTable() {
            // Supprimer le modal s'il existe
            const modal = document.querySelector('.modal');
            if (modal) {
                modal.remove();
            }
            
            // Retourner à l'onglet Table attributaire
            const attributeTab = document.querySelector('[data-tab="attributeTable"]');
            if (attributeTab) {
                attributeTab.click();
            }
            
            drawingWorkflow.originalTab = null;
        }
        
        function showDrawingNotification() {
            // Afficher une notification temporaire
            const notification = document.createElement('div');
            notification.className = 'drawing-notification';
            notification.innerHTML = `
                <div class="alert alert-info alert-dismissible">
                    <i class="fas fa-info-circle"></i>
                    <strong>Mode Dessin activé !</strong> Cliquez sur la carte pour placer les bornes de la parcelle.
                    <button type="button" class="btn-close" onclick="this.parentElement.parentElement.remove()"></button>
                </div>
            `;
            notification.style.position = 'fixed';
            notification.style.top = '20px';
            notification.style.right = '20px';
            notification.style.zIndex = '10000';
            notification.style.maxWidth = '400px';
            
            document.body.appendChild(notification);
            
            // Supprimer automatiquement après 5 secondes
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 5000);
        }</script>
    
    <script>
        // Variables globales
        let map;
        let urbatimsLayer;
        let currentBasemap;
        let filteredData;
        let measureTool = false;
        let measurePath = null;
        let measureMarkers = [];
        let totalDistance = 0;
        
        // Données URBATIMS intégrées
        const urbatimsGeoJsonData = {"type": "FeatureCollection", "name": "URBATIMS", "crs": {"type": "name", "properties": {"name": "urn:ogc:def:crs:OGC:1.3:CRS84"}}, "features": [{"type": "Feature", "properties": {"ID_BATI": 1, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.0005660131009528413", "ID_PROPRIE": 22, "ID_PARCELL": null, "NOM": "LEBINGA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564493340957913, -1.634651418731815], [13.564487287969408, -1.634635277429128], [13.56451049109201, -1.634627206777793], [13.564519570574767, -1.634643348080474], [13.564519570574767, -1.634643348080474], [13.564493340957913, -1.634651418731815]]]}}, {"type": "Feature", "properties": {"ID_BATI": 31, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.006856123887181456", "ID_PROPRIE": 10, "ID_PARCELL": null, "NOM": "LEKOGO MFOUDOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564965236138505, -1.634581664090383], [13.56496066323524, -1.634668549254511], [13.564896707661605, -1.634665183171712], [13.564901280564868, -1.634578298007568], [13.564965236138505, -1.634581664090383]]]}}, {"type": "Feature", "properties": {"ID_BATI": 32, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.0025107573684243108", "ID_PROPRIE": 10, "ID_PARCELL": null, "NOM": "LEKOGO MFOUDOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564694098409985, -1.634652427563229], [13.564695107241402, -1.634609047812268], [13.564746557643693, -1.634611065475112], [13.564745548812274, -1.634637295091962], [13.56473142517243, -1.634651418731805], [13.56473142517243, -1.634651418731805], [13.56473142517243, -1.634651418731805], [13.564694098409985, -1.634652427563229]]]}}, {"type": "Feature", "properties": {"ID_BATI": 33, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.010950223461250425", "ID_PROPRIE": 10, "ID_PARCELL": null, "NOM": "LEKOGO MFOUDOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564678986979573, -1.634502428038895], [13.56477249979713, -1.634513135613416], [13.564754032308258, -1.634610042920939], [13.564667795328603, -1.63460016845766], [13.564678986979573, -1.634502428038895]]]}}, {"type": "Feature", "properties": {"ID_BATI": 34, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.015563501694309525", "ID_PROPRIE": 10, "ID_PARCELL": null, "NOM": "LEKOGO MFOUDOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564727527984019, -1.634681601452662], [13.564768393773704, -1.634596338262102], [13.564889032446615, -1.634654159164485], [13.56484816665693, -1.634739422355041], [13.564727527984019, -1.634681601452662]]]}}, {"type": "Feature", "properties": {"ID_BATI": 35, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "En dur", "SUPERFICIE": "0.014248486817028606", "ID_PROPRIE": 11, "ID_PARCELL": null, "NOM": "MAKITA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56493811028298, -1.634151219594405], [13.565016847939773, -1.634160241617621], [13.565000214215331, -1.634305408667555], [13.564921476558538, -1.634296386644448], [13.56493811028298, -1.634151219594405]]]}}, {"type": "Feature", "properties": {"ID_BATI": 2, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.007015895437257132", "ID_PROPRIE": 8, "ID_PARCELL": null, "NOM": "ONGOUMGOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564260677734694, -1.634378934012661], [13.564335630756261, -1.634391783102103], [13.564322961683217, -1.634465686028652], [13.56424800866165, -1.634452836939209], [13.564260677734694, -1.634378934012661]]]}}, {"type": "Feature", "properties": {"ID_BATI": 3, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.014729176679393276", "ID_PROPRIE": 9, "ID_PARCELL": null, "NOM": "KAMA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56436132893515, -1.634258295339753], [13.564352341506037, -1.634337794091778], [13.564306703183036, -1.634332634624632], [13.564304935709401, -1.634349666642269], [13.564269961645607, -1.634346037258303], [13.5642692437944, -1.634356805025397], [13.564233713246836, -1.634354436322204], [13.564234518389469, -1.634342359184522], [13.564224720435732, -1.63434134241583], [13.564226564242801, -1.634323574821392], [13.564226247373428, -1.634323538998959], [13.564235234802538, -1.634244040246806], [13.56436132893515, -1.634258295339753]]]}}, {"type": "Feature", "properties": {"ID_BATI": 36, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "Semi-dur", "SUPERFICIE": "0.014134679256116214", "ID_PROPRIE": 19, "ID_PARCELL": null, "NOM": "SOKOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563495040753367, -1.633851901418049], [13.563517323351164, -1.633874770400104], [13.563520969285037, -1.633871207328408], [13.563556019504631, -1.633907072669332], [13.563428254501787, -1.634031933922132], [13.563393204282193, -1.633996068581217], [13.563460782570019, -1.633930026163454], [13.563438417627083, -1.633907072669337], [13.563495040753367, -1.633851901418049]]]}}, {"type": "Feature", "properties": {"ID_BATI": 37, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.007426221859530778", "ID_PROPRIE": 17, "ID_PARCELL": null, "NOM": "BASSIROU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56305552157977, -1.63327573705522], [13.563030775185325, -1.633226244266267], [13.56312833308664, -1.633177465315666], [13.563153079481083, -1.633226958104554], [13.56305552157977, -1.63327573705522]]]}}, {"type": "Feature", "properties": {"ID_BATI": 4, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.0055898681480786765", "ID_PROPRIE": 20, "ID_PARCELL": null, "NOM": "MIYAMBENE OKETI", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562452969714457, -1.633718279198942], [13.56247010183381, -1.633676400685315], [13.562459632205275, -1.633665931056893], [13.562469150049424, -1.633644040015562], [13.56253196781995, -1.633666882841222], [13.562506269641062, -1.633738266671454], [13.562452969714457, -1.633718279198942]]]}}, {"type": "Feature", "properties": {"ID_BATI": 38, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.016912763353652552", "ID_PROPRIE": 21, "ID_PARCELL": null, "NOM": "OMBOUMBOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56263038827592, -1.634386816528891], [13.562544727679608, -1.634343748284722], [13.562606593665691, -1.634226202911013], [13.562693443992488, -1.634272602400706], [13.562689874800924, -1.634285689436241], [13.562711289950075, -1.634296397010705], [13.562694633723083, -1.63432614027335], [13.562670839112911, -1.634314242968226], [13.56263038827592, -1.634386816528891]]]}}, {"type": "Feature", "properties": {"ID_BATI": 441, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01650547082363628", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562009040335681, -1.62941480034487], [13.562073761675096, -1.629525207335569], [13.561983335418574, -1.629578215830746], [13.561918614079161, -1.629467808840111], [13.562009040335681, -1.62941480034487]]]}}, {"type": "Feature", "properties": {"ID_BATI": 5, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.004873856839095242", "ID_PROPRIE": 1, "ID_PARCELL": null, "NOM": "LAURA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562186431601276, -1.634378994771735], [13.562120758477477, -1.634362338544628], [13.562134559351309, -1.634302852019519], [13.562195949445197, -1.634319984138816], [13.562186431601276, -1.634378994771735]]]}}, {"type": "Feature", "properties": {"ID_BATI": 6, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.007835849979544581", "ID_PROPRIE": 6, "ID_PARCELL": null, "NOM": "ETOUGHE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561896175839308, -1.633248335650359], [13.561914259742878, -1.633236914237507], [13.561909500820946, -1.633228348177902], [13.561972318591472, -1.633197891077035], [13.562006582829838, -1.633256901709962], [13.561921874017969, -1.633303539145629], [13.561896175839308, -1.633248335650359]]]}}, {"type": "Feature", "properties": {"ID_BATI": 7, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.009278503667376935", "ID_PROPRIE": 7, "ID_PARCELL": null, "NOM": "PAKAMOYE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562482475031063, -1.633203601783353], [13.562461535774162, -1.633239174725471], [13.56243119764639, -1.633287358810782], [13.562387869262125, -1.63326797480937], [13.562402525141351, -1.6332407213751], [13.562372068040474, -1.633224541040249], [13.562384441237555, -1.633205505352175], [13.562373019824747, -1.63320074643025], [13.562384441237555, -1.633182662526506], [13.562400621572465, -1.633193132154986], [13.56242536796691, -1.633163626838551], [13.562482475031063, -1.633203601783353]]]}}, {"type": "Feature", "properties": {"ID_BATI": 8, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.0031492279069905635", "ID_PROPRIE": 7, "ID_PARCELL": null, "NOM": "PAKAMOYE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562286288471057, -1.633081862609738], [13.562299613452751, -1.633034273389626], [13.562347450293885, -1.633049599914675], [13.562331974122458, -1.633100898297702], [13.562286288471057, -1.633081862609738]]]}}, {"type": "Feature", "properties": {"ID_BATI": 39, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.02349399129903286", "ID_PROPRIE": 2, "ID_PARCELL": null, "NOM": "AKEDENGUE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563536172702925, -1.634836663475089], [13.563656759411572, -1.634895165937674], [13.563628922483417, -1.63495254409565], [13.563630161412561, -1.634953257064353], [13.563620064094891, -1.634970803222872], [13.563594959087027, -1.635014428318468], [13.563457650489681, -1.634935411106768], [13.563492852815159, -1.634874239852654], [13.563512466616771, -1.634885527040348], [13.563536172702925, -1.634836663475089]]]}}, {"type": "Feature", "properties": {"ID_BATI": 9, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.014495280099354205", "ID_PROPRIE": 18, "ID_PARCELL": null, "NOM": "MAPILA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563138717679523, -1.631787368896939], [13.56320492739053, -1.63177343001042], [13.563220750725122, -1.631848590850216], [13.563229611308373, -1.631862024613277], [13.563210451296982, -1.631867159663562], [13.563179518303912, -1.631871323720299], [13.563180708034396, -1.63188203129482], [13.563115867721876, -1.631884410755839], [13.563111108799944, -1.631889169677784], [13.563099806360242, -1.631886195351576], [13.563084339863678, -1.631834442074701], [13.563095047438253, -1.631833847209399], [13.563090288516094, -1.631795180968082], [13.563138717679523, -1.631787368896939]]]}}, {"type": "Feature", "properties": {"ID_BATI": 10, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.007701906421515741", "ID_PROPRIE": 18, "ID_PARCELL": null, "NOM": "MAPILA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563226075466503, -1.631793912758265], [13.563324578501579, -1.631781835146109], [13.5633374572393, -1.63183671731384], [13.563324251424376, -1.631839816211603], [13.563236537960677, -1.631860399193951], [13.563226075466503, -1.631793912758265]]]}}, {"type": "Feature", "properties": {"ID_BATI": 11, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.010345032667060149", "ID_PROPRIE": 18, "ID_PARCELL": null, "NOM": "MAPILA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56309446624931, -1.631710730775302], [13.563181364121135, -1.631687031355621], [13.563193576247215, -1.631731809151112], [13.563218198221534, -1.631725959325701], [13.563227696779563, -1.631765938852708], [13.563115078999544, -1.631786310859519], [13.56309446624931, -1.631710730775302]]]}}, {"type": "Feature", "properties": {"ID_BATI": 12, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.02039392460636227", "ID_PROPRIE": 15, "ID_PARCELL": null, "NOM": "LEVOUA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565246152273517, -1.63169823483492], [13.565239984045263, -1.631732600678852], [13.565257652942876, -1.631736355319738], [13.565233382440681, -1.631850569447918], [13.565183369065323, -1.63183994160568], [13.565181283049355, -1.631859894726342], [13.565121757083318, -1.631853671533755], [13.56512450031795, -1.631827431996844], [13.565120329406682, -1.631826545678275], [13.565128721942415, -1.631787051392679], [13.565144599909104, -1.631712331549922], [13.565191533840675, -1.631722305010386], [13.565197423943346, -1.631689488724255], [13.565246152273517, -1.63169823483492]]]}}, {"type": "Feature", "properties": {"ID_BATI": 13, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.010211065141577274", "ID_PROPRIE": 14, "ID_PARCELL": null, "NOM": "KALA BIKOUYA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56124839907443, -1.630904623511587], [13.561340709464162, -1.630947800951961], [13.561306207279586, -1.631021564243092], [13.561213896889683, -1.630978386802718], [13.56124839907443, -1.630904623511587]]]}}, {"type": "Feature", "properties": {"ID_BATI": 14, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.011268229346594308", "ID_PROPRIE": 13, "ID_PARCELL": null, "NOM": "MFOULOU", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561105631413966, -1.630790409383221], [13.561153220634196, -1.630697610404075], [13.561231358244186, -1.630737680973316], [13.561183769023955, -1.630830479952582], [13.561105631413966, -1.630790409383221]]]}}, {"type": "Feature", "properties": {"ID_BATI": 40, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.011491156550269806", "ID_PROPRIE": 12, "ID_PARCELL": null, "NOM": "Assiguisami", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560501129345482, -1.630154438942894], [13.56048209365747, -1.630256755766198], [13.560393870134192, -1.630240342087398], [13.560412905822261, -1.630138025264212], [13.560501129345482, -1.630154438942894]]]}}, {"type": "Feature", "properties": {"ID_BATI": 41, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.01559090967832599", "ID_PROPRIE": 12, "ID_PARCELL": null, "NOM": "Assiguisami", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560617722934694, -1.630276981184686], [13.560708641559472, -1.630257498622374], [13.560737195091463, -1.630390748438682], [13.560646276466855, -1.630410231001116], [13.560617722934694, -1.630276981184686]]]}}, {"type": "Feature", "properties": {"ID_BATI": 42, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.010636018957931082", "ID_PROPRIE": 12, "ID_PARCELL": null, "NOM": "Assiguisami", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560772506873207, -1.630329983678629], [13.560870064774349, -1.630369244785236], [13.560839376488502, -1.630445500526093], [13.56074181858719, -1.630406239419463], [13.560772506873207, -1.630329983678629]]]}}, {"type": "Feature", "properties": {"ID_BATI": 15, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.005044077455571096", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562349742658569, -1.632752981733175], [13.562418434739584, -1.632753991910814], [13.562417557297294, -1.632813657988831], [13.56234886521628, -1.632812647811194], [13.562349742658569, -1.632752981733175]]]}}, {"type": "Feature", "properties": {"ID_BATI": 55, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de Bornage", "NOM_BATI": null, "USAGE_BATI": "Commerce", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.006336683196341619", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": "LI", "PRENOM": "AMIDOU"}, "geometry": {"type": "Polygon", "coordinates": [[[13.56241379019616, -1.630457384247561], [13.56246380382089, -1.630495075674965], [13.562414311032, -1.630560748798701], [13.562364297407271, -1.63052305737131], [13.56241379019616, -1.630457384247561]]]}}, {"type": "Feature", "properties": {"ID_BATI": 56, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004344832580682123", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562821153920424, -1.630395518261479], [13.562893489534929, -1.630468805660368], [13.562869083359715, -1.630492894872307], [13.56279674774504, -1.630419607473413], [13.562821153920424, -1.630395518261479]]]}}, {"type": "Feature", "properties": {"ID_BATI": 57, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011649779084743931", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562785937897445, -1.630405987889899], [13.562869083359715, -1.630492894872307], [13.562812201977238, -1.63054731430697], [13.562729056514797, -1.630460407324563], [13.562785937897445, -1.630405987889899]]]}}, {"type": "Feature", "properties": {"ID_BATI": 438, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019032073800191212", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562537519297791, -1.630883396298705], [13.562534461303414, -1.630928501718191], [13.562534666815282, -1.630928517526794], [13.56253292560973, -1.630951153199356], [13.56252806031165, -1.631014402072257], [13.562404328339426, -1.631004884228214], [13.56241093484289, -1.630918999682766], [13.562427929934984, -1.630920306997502], [13.562430922315343, -1.630876169384638], [13.562537519297791, -1.630883396298705]]]}}, {"type": "Feature", "properties": {"ID_BATI": 59, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01439546468241606", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562697421948032, -1.630968492471659], [13.56263707814253, -1.630915494868469], [13.562733208367206, -1.630806039662223], [13.562793552172709, -1.630859037265336], [13.562697421948032, -1.630968492471659]]]}}, {"type": "Feature", "properties": {"ID_BATI": 60, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009162270026886835", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562793552172709, -1.630859037265336], [13.562747543640228, -1.630811920093606], [13.562828445314437, -1.630732921988284], [13.56287445384686, -1.630780039159965], [13.562793552172709, -1.630859037265336]]]}}, {"type": "Feature", "properties": {"ID_BATI": 61, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006137164169619791", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562766902209376, -1.630750533843472], [13.562725331045101, -1.630710241791973], [13.562785293462525, -1.630648375805884], [13.562826864626857, -1.63068866785732], [13.562766902209376, -1.630750533843472]]]}}, {"type": "Feature", "properties": {"ID_BATI": 62, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007602480146159814", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562507065067564, -1.630639175068433], [13.562526478404607, -1.630646845560711], [13.562526634477479, -1.630646475444854], [13.562542883902893, -1.630653327612217], [13.562586063173057, -1.630671535738152], [13.562552750718908, -1.630750533843472], [13.562493322023329, -1.630725473550231], [13.562514178697256, -1.630676013438054], [13.562495435755295, -1.630668607828627], [13.562507065067564, -1.630639175068433]]]}}, {"type": "Feature", "properties": {"ID_BATI": 63, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006019241840647009", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562552750718908, -1.630750533843472], [13.56253657038394, -1.630813351614111], [13.562503464269469, -1.630804824281534], [13.5624578620085, -1.630793181151088], [13.562468993691482, -1.630749582059137], [13.562487693692674, -1.63075435652751], [13.562492664743788, -1.630735057152776], [13.562552750718908, -1.630750533843472]]]}}, {"type": "Feature", "properties": {"ID_BATI": 64, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0038354465871118008", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562618423842538, -1.630620139380418], [13.562668346372845, -1.630638214779251], [13.562648358900391, -1.63069341827463], [13.562598436370251, -1.630675342875685], [13.562618423842538, -1.630620139380418]]]}}, {"type": "Feature", "properties": {"ID_BATI": 65, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012123293549008667", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563112875839579, -1.630623946518028], [13.563175038845372, -1.630695174962054], [13.563096516632243, -1.630763703439013], [13.563034353626506, -1.630692474994996], [13.563112875839579, -1.630623946518028]]]}}, {"type": "Feature", "properties": {"ID_BATI": 43, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.02427720091743977", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562120888508389, -1.630890417613791], [13.5620190376153, -1.63092018941324], [13.561973827856207, -1.630765524447789], [13.562102318750362, -1.630717935227716], [13.56212582633276, -1.63078140569962], [13.562092618623979, -1.630793704851045], [13.562120888508389, -1.630890417613791]]]}}, {"type": "Feature", "properties": {"ID_BATI": 68, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0169702562043909", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56199048408314, -1.631298523713205], [13.56209755982843, -1.631253313954064], [13.562143716983996, -1.631362633533065], [13.562036641238763, -1.631407843292101], [13.56199048408314, -1.631298523713205]]]}}, {"type": "Feature", "properties": {"ID_BATI": 69, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016649803698435425", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562102318750362, -1.631189068506906], [13.562197608827717, -1.63114714087299], [13.562249956969708, -1.631266113923234], [13.562154666892582, -1.631308041557141], [13.562102318750362, -1.631189068506906]]]}}, {"type": "Feature", "properties": {"ID_BATI": 70, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00832378787281923", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561982869807935, -1.631143382855618], [13.56203749658016, -1.631112758755985], [13.562090320614573, -1.631206985411894], [13.56203569384229, -1.631237609511458], [13.561982869807935, -1.631143382855618]]]}}, {"type": "Feature", "properties": {"ID_BATI": 71, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008316264830750878", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562042832225359, -1.631081992761658], [13.562122782115068, -1.631053439229565], [13.562149559126624, -1.631128414861504], [13.562069609236687, -1.631156968393559], [13.562042832225359, -1.631081992761658]]]}}, {"type": "Feature", "properties": {"ID_BATI": 72, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004496701894461876", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56195574395258, -1.631037734786956], [13.562027127782642, -1.630996332165404], [13.562049347148331, -1.631034641416415], [13.5619779633181, -1.631076044037913], [13.56195574395258, -1.631037734786956]]]}}, {"type": "Feature", "properties": {"ID_BATI": 73, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01899498723834986", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562172750796151, -1.631330408490607], [13.562298386337433, -1.631274729103094], [13.562343903410408, -1.631377434293428], [13.562218267869298, -1.631433113681005], [13.562172750796151, -1.631330408490607]]]}}, {"type": "Feature", "properties": {"ID_BATI": 74, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004887934875884094", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562325512192785, -1.631440339589118], [13.562299377823253, -1.631380384270763], [13.562355057210766, -1.63135611376845], [13.5623811915803, -1.631416069086808], [13.562325512192785, -1.631440339589118]]]}}, {"type": "Feature", "properties": {"ID_BATI": 75, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014252240322437137", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562205685598599, -1.631165497170632], [13.562307783840822, -1.631130422903758], [13.562342644312139, -1.631231898805031], [13.562240546069916, -1.631266973071837], [13.562205685598599, -1.631165497170632]]]}}, {"type": "Feature", "properties": {"ID_BATI": 76, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008155751802376472", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562599626100678, -1.631244747894468], [13.56263389033927, -1.631360389699302], [13.562581197730253, -1.631376002324201], [13.56254693349183, -1.631260360519259], [13.562599626100678, -1.631244747894468]]]}}, {"type": "Feature", "properties": {"ID_BATI": 77, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012212362195177412", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562505399444888, -1.631244747894473], [13.562509524306392, -1.631269497063781], [13.56252966994714, -1.631264735366863], [13.562554679766038, -1.631370546138846], [13.562476157552794, -1.631389105934663], [13.562451147733839, -1.631283295162691], [13.56246717267561, -1.631279507449172], [13.562462569146819, -1.631251886277429], [13.562505399444888, -1.631244747894473]]]}}, {"type": "Feature", "properties": {"ID_BATI": 78, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008625202252682675", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562407020198293, -1.631489102469453], [13.562415390512683, -1.631509828962358], [13.562415573632848, -1.631509757398129], [13.562421927080209, -1.631526014748373], [13.562429732584917, -1.631545987657663], [13.562305524720273, -1.631594528662271], [13.562291365768433, -1.631558298402691], [13.56233781425152, -1.631540146121891], [13.562329795222695, -1.631520289478951], [13.562407020198293, -1.631489102469453]]]}}, {"type": "Feature", "properties": {"ID_BATI": 79, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011555150457134004", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562128741139077, -1.63145197341816], [13.562152763323866, -1.63150886806608], [13.562108927788133, -1.631527376403258], [13.56208490560357, -1.631470481755403], [13.562066389487597, -1.631478299670967], [13.562036641238763, -1.631407843292101], [13.562114367639026, -1.631375025478753], [13.562144115887861, -1.631445481857606], [13.562128741139077, -1.63145197341816]]]}}, {"type": "Feature", "properties": {"ID_BATI": 80, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.031460396623369885", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562289820277728, -1.631474603827593], [13.562322627713456, -1.631546081090843], [13.562240935814714, -1.631583576954372], [13.562256983715827, -1.631611660781569], [13.562181554030076, -1.631654763459096], [13.562170838810403, -1.631636011824694], [13.562105483033463, -1.631667522645665], [13.562059964344542, -1.631573113513247], [13.562118711482187, -1.63154478900038], [13.562194141167936, -1.631501686322789], [13.562201761558299, -1.631515022005946], [13.562289820277728, -1.631474603827593]]]}}, {"type": "Feature", "properties": {"ID_BATI": 81, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009933867590292357", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562589632364563, -1.631484597563831], [13.56263389033927, -1.631561692100374], [13.56255512545414, -1.631606908978888], [13.562510867479432, -1.631529814442273], [13.562589632364563, -1.631484597563831]]]}}, {"type": "Feature", "properties": {"ID_BATI": 82, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.030155908914716565", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562723833965151, -1.631794403386772], [13.562730218263937, -1.631820520972154], [13.562766664263393, -1.631810107829432], [13.562817037003867, -1.63198641242132], [13.562779142313275, -1.631997239475759], [13.56278950708895, -1.632019976290163], [13.56273727153939, -1.63204378832233], [13.562723322156616, -1.632013188091887], [13.562707105905304, -1.632017821306593], [13.56265673316483, -1.631841516714697], [13.562666578626022, -1.63183870372575], [13.562659588517931, -1.631810107829445], [13.562723833965151, -1.631794403386772]]]}}, {"type": "Feature", "properties": {"ID_BATI": 83, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01810981883823406", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56258467306668, -1.631924472239462], [13.562647791400877, -1.63206122862993], [13.562559066523137, -1.632102178573462], [13.56249594818911, -1.631965422182979], [13.56258467306668, -1.631924472239462]]]}}, {"type": "Feature", "properties": {"ID_BATI": 44, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Inacheve", "TYPE_BATI": "En dur", "SUPERFICIE": "0.010097586127114483", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": "ANGELE \n"}, "geometry": {"type": "Polygon", "coordinates": [[[13.56220145461009, -1.63206273144737], [13.562172793926834, -1.631990124383202], [13.56227058421399, -1.631951522954008], [13.562299244897247, -1.632024130018174], [13.56220145461009, -1.63206273144737]]]}}, {"type": "Feature", "properties": {"ID_BATI": 86, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015339945205347613", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562290120841226, -1.631808755293662], [13.562343077584956, -1.631911138331533], [13.562247009158853, -1.631960828896868], [13.562194052415123, -1.631858445858994], [13.562290120841226, -1.631808755293662]]]}}, {"type": "Feature", "properties": {"ID_BATI": 87, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014791858772886917", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561777660081532, -1.63201764692309], [13.56185906531556, -1.631967198609003], [13.561925189284466, -1.632073898649933], [13.561843784050438, -1.632124346963957], [13.561777660081532, -1.63201764692309]]]}}, {"type": "Feature", "properties": {"ID_BATI": 88, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01745485896551545", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561869331947548, -1.632131861051277], [13.5619805404408, -1.632249080814573], [13.56192030814043, -1.63230622427914], [13.561876709793466, -1.632260269264575], [13.561809099647178, -1.632189004515911], [13.561810845554248, -1.632187348142571], [13.561799900603148, -1.632175230518219], [13.561836269963123, -1.6321423807737], [13.56184641013198, -1.632153607389167], [13.561869331947548, -1.632131861051277]]]}}, {"type": "Feature", "properties": {"ID_BATI": 89, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.018123547122022136", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56226166104972, -1.633242624943881], [13.562283147214432, -1.633216438680732], [13.562292118150596, -1.633205505352131], [13.562370782326013, -1.633256827036683], [13.562422175690585, -1.633290356836372], [13.562392312429779, -1.633355154477846], [13.562219488419714, -1.633275505151571], [13.56223960191568, -1.633231862660521], [13.56226166104972, -1.633242624943881]]]}}, {"type": "Feature", "properties": {"ID_BATI": 90, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012338119375158567", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562485487113179, -1.633283019238994], [13.562581667431857, -1.633343131938094], [13.562534809920521, -1.633418103955987], [13.56243862960207, -1.633357991256896], [13.562485487113179, -1.633283019238994]]]}}, {"type": "Feature", "properties": {"ID_BATI": 91, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01541431273354683", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562205963062524, -1.633415267176979], [13.562291623658666, -1.633505436225561], [13.562218595813363, -1.633574812678715], [13.56213293521705, -1.633484643630035], [13.562205963062524, -1.633415267176979]]]}}, {"type": "Feature", "properties": {"ID_BATI": 94, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007814145184482913", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561986551710845, -1.633107189594174], [13.562054178497362, -1.633042568442642], [13.562101084712594, -1.63309165634234], [13.562033457926134, -1.633156277493874], [13.561986551710845, -1.633107189594174]]]}}, {"type": "Feature", "properties": {"ID_BATI": 95, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012738278333126801", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561804710796082, -1.633038059990212], [13.561933953099185, -1.63306210506982], [13.561919548676087, -1.633139528843564], [13.561790306373041, -1.633115483763957], [13.561804710796082, -1.633038059990212]]]}}, {"type": "Feature", "properties": {"ID_BATI": 96, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01228810451088939", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562704898465029, -1.633162793840825], [13.562650797035758, -1.633261979794334], [13.562573196135816, -1.633219652030673], [13.562627297565086, -1.633120466077229], [13.562704898465029, -1.633162793840825]]]}}, {"type": "Feature", "properties": {"ID_BATI": 97, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011971308696584311", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56203614468751, -1.633792474363811], [13.561946404165155, -1.633758287498044], [13.561982471784631, -1.633663609997028], [13.562072212306987, -1.633697796862688], [13.56203614468751, -1.633792474363811]]]}}, {"type": "Feature", "properties": {"ID_BATI": 98, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011120979110605549", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.5622811039363, -1.633790971546326], [13.562198607236382, -1.633756376156043], [13.562237680490853, -1.633663201472416], [13.562320177190827, -1.633697796862688], [13.5622811039363, -1.633790971546326]]]}}, {"type": "Feature", "properties": {"ID_BATI": 99, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007780798510625027", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562982919698301, -1.633461854518826], [13.563040026762394, -1.633536995392604], [13.562986681314555, -1.633577537933153], [13.562929574250404, -1.633502397059262], [13.562982919698301, -1.633461854518826]]]}}, {"type": "Feature", "properties": {"ID_BATI": 100, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007614065210113767", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562740966084505, -1.633198861460191], [13.562805627906869, -1.633237383397039], [13.562763549017518, -1.633308015818438], [13.562698887195154, -1.633269493881701], [13.562740966084505, -1.633198861460191]]]}}, {"type": "Feature", "properties": {"ID_BATI": 101, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.033302939416494884", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562661316758067, -1.632920840226965], [13.562758673357507, -1.633011158999692], [13.562647197931426, -1.63313132082249], [13.562554267535972, -1.633045108286703], [13.562549841332213, -1.633041002049654], [13.56255055470183, -1.633040233092865], [13.562546167164555, -1.633034471970177], [13.56252594174606, -1.633009487629629], [13.562509880384255, -1.632980339232343], [13.562550331221416, -1.632954760026445], [13.562579479618705, -1.632935724338499], [13.562581264214487, -1.632935724338488], [13.562609888689337, -1.632976275677665], [13.562661316758067, -1.632920840226965]]]}}, {"type": "Feature", "properties": {"ID_BATI": 103, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01625631033090176", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562055681314803, -1.632854716257895], [13.562152397290959, -1.63284504466031], [13.562165922648376, -1.632980298233293], [13.562069206672163, -1.632989969830874], [13.562055681314803, -1.632854716257895]]]}}, {"type": "Feature", "properties": {"ID_BATI": 104, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013265557708207053", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562066201037112, -1.632722468319967], [13.562180179835423, -1.63275947442332], [13.562152397290959, -1.63284504466031], [13.56203841849265, -1.632808038556897], [13.562066201037112, -1.632722468319967]]]}}, {"type": "Feature", "properties": {"ID_BATI": 105, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014727938525564968", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561619864246326, -1.632964421933826], [13.561770145994046, -1.632964421933818], [13.561770145994046, -1.63304407126009], [13.561619864246326, -1.63304407126008], [13.561619864246326, -1.632964421933826]]]}}, {"type": "Feature", "properties": {"ID_BATI": 106, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006282994307747504", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561771648811487, -1.632883269790002], [13.561834550764615, -1.632884434640966], [13.561833047947232, -1.632965586784785], [13.561770145994046, -1.632964421933818], [13.561771648811487, -1.632883269790002]]]}}, {"type": "Feature", "properties": {"ID_BATI": 107, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0033871658573600143", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56178519683732, -1.632964700653079], [13.561850574807181, -1.63296591135628], [13.561849795320313, -1.633008003640672], [13.561784417350625, -1.633006792937514], [13.56178519683732, -1.632964700653079]]]}}, {"type": "Feature", "properties": {"ID_BATI": 108, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008786748046905268", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561998574250651, -1.632635304906216], [13.562075217942038, -1.63268640070049], [13.562032214241867, -1.632750906250637], [13.56195557055048, -1.632699810456363], [13.561998574250651, -1.632635304906216]]]}}, {"type": "Feature", "properties": {"ID_BATI": 109, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004624021262908355", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561848292502873, -1.632796106376301], [13.561884360122349, -1.632738999312205], [13.561931402773212, -1.632768710460035], [13.561895335153736, -1.632825817524177], [13.561848292502873, -1.632796106376301]]]}}, {"type": "Feature", "properties": {"ID_BATI": 110, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0134552235705778", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562646288583267, -1.632794603558805], [13.562650797035758, -1.632902806417239], [13.56254990771555, -1.632907010138861], [13.562545399263115, -1.632798807280552], [13.562646288583267, -1.632794603558805]]]}}, {"type": "Feature", "properties": {"ID_BATI": 111, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004365583361664903", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562496006835715, -1.632889281059924], [13.562548060574786, -1.632893908058969], [13.562542049304739, -1.632961534845371], [13.56248999556567, -1.632956907846337], [13.562496006835715, -1.632889281059924]]]}}, {"type": "Feature", "properties": {"ID_BATI": 112, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003661189788489719", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562383295524853, -1.632973438838626], [13.562330965760168, -1.632968099066718], [13.562336708183068, -1.632911823322049], [13.562389037947753, -1.632917163093958], [13.562383295524853, -1.632973438838626]]]}}, {"type": "Feature", "properties": {"ID_BATI": 113, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010409596576489275", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562975405610985, -1.632919337409416], [13.563085111286796, -1.632952399393956], [13.563063805559295, -1.633023095671611], [13.562954099883486, -1.632990033687063], [13.562975405610985, -1.632919337409416]]]}}, {"type": "Feature", "properties": {"ID_BATI": 114, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.017924178062594727", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562729266689075, -1.632591178384759], [13.562773131894062, -1.632653842963459], [13.562795453846377, -1.632634794897508], [13.562835643585572, -1.632681892248066], [13.56272293227471, -1.632778072566629], [13.562682742535685, -1.632730975215962], [13.562721441182475, -1.63269795237079], [13.562673852395847, -1.632629968390117], [13.562729266689075, -1.632591178384759]]]}}, {"type": "Feature", "properties": {"ID_BATI": 115, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.027374523172783664", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561741592461885, -1.63246248089638], [13.561903896749584, -1.632608254191669], [13.561835752074785, -1.632684126613064], [13.561673447787086, -1.63253835331779], [13.561741592461885, -1.63246248089638]]]}}, {"type": "Feature", "properties": {"ID_BATI": 116, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014811419686790396", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562545599812381, -1.632620276731354], [13.562547410919706, -1.632675515503483], [13.562578175971568, -1.632676149834474], [13.562577158979366, -1.632725473954908], [13.562431385684079, -1.632722468319973], [13.56243240267628, -1.632673144199541], [13.562455578427887, -1.632673622050107], [13.562453927946365, -1.632623282366469], [13.562545599812381, -1.632620276731354]]]}}, {"type": "Feature", "properties": {"ID_BATI": 117, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006858218045136891", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56250502374047, -1.632778072566623], [13.56250051528798, -1.632856219075396], [13.562429425872722, -1.632852117762986], [13.562433934325213, -1.632773971254146], [13.56250502374047, -1.632778072566623]]]}}, {"type": "Feature", "properties": {"ID_BATI": 118, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00961484435882885", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562157872903299, -1.63230318224378], [13.562235869130179, -1.632329180986068], [13.562205812780803, -1.632419350034745], [13.562127816553698, -1.632393351292358], [13.562157872903299, -1.63230318224378]]]}}, {"type": "Feature", "properties": {"ID_BATI": 119, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009645405391114763", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56228260675374, -1.633977320913524], [13.562344222270326, -1.633894665952252], [13.562405186012484, -1.633940111650925], [13.562343570496068, -1.634022766612183], [13.56228260675374, -1.633977320913524]]]}}, {"type": "Feature", "properties": {"ID_BATI": 120, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010554094181815162", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562496006835715, -1.633748892656965], [13.562563901769465, -1.633791892781748], [13.562506794705314, -1.633882061830432], [13.562438899771564, -1.633839061705547], [13.562496006835715, -1.633748892656965]]]}}, {"type": "Feature", "properties": {"ID_BATI": 121, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.017240021804967545", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.5622119743324, -1.633954778651343], [13.562171398260489, -1.63402240543775], [13.562152392039536, -1.634011001705174], [13.562138336276064, -1.634034427977663], [13.562058333345533, -1.633986426219443], [13.56212596013205, -1.633873714908589], [13.562205963062524, -1.633921716666811], [13.562192968111447, -1.633943374918718], [13.5622119743324, -1.633954778651343]]]}}, {"type": "Feature", "properties": {"ID_BATI": 122, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007811164100025781", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562571147709491, -1.634070495597137], [13.56251927361285, -1.634023515283105], [13.562580164614417, -1.633956281468845], [13.562632038711058, -1.634003261782885], [13.562571147709491, -1.634070495597137]]]}}, {"type": "Feature", "properties": {"ID_BATI": 123, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006997162872611079", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562592187154166, -1.63394576174654], [13.562636587959162, -1.633887038101195], [13.562698203475577, -1.633933625443097], [13.562653802670752, -1.633992349088314], [13.562592187154166, -1.63394576174654]]]}}, {"type": "Feature", "properties": {"ID_BATI": 124, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016249287444207585", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562886739379792, -1.634028416707791], [13.562813624090722, -1.634107381219909], [13.562787085696641, -1.634082808632746], [13.562772525251546, -1.63409904912913], [13.562728943544585, -1.634059975874723], [13.562744131124987, -1.634043035881118], [13.562732471947015, -1.634032240346022], [13.562805587235971, -1.633953275833907], [13.562886739379792, -1.634028416707791]]]}}, {"type": "Feature", "properties": {"ID_BATI": 125, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.020004334859245864", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562246539134435, -1.63398333218334], [13.562312663103341, -1.634020902620313], [13.562304836593228, -1.634034677278233], [13.562356746211151, -1.634064156814468], [13.562303646198416, -1.634157659010779], [13.562181917982855, -1.634088529406876], [13.56223501799559, -1.633995027210521], [13.562238704654362, -1.633997120868453], [13.562246539134435, -1.63398333218334]]]}}, {"type": "Feature", "properties": {"ID_BATI": 126, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01478072684200015", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562595192789217, -1.634560414094718], [13.562698887195154, -1.634619023976312], [13.5626492619229, -1.634706822534943], [13.562545567516963, -1.634648212653312], [13.562595192789217, -1.634560414094718]]]}}, {"type": "Feature", "properties": {"ID_BATI": 127, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011835141583019867", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562928818269143, -1.634593476079268], [13.562987428150734, -1.634682142310346], [13.562911932453403, -1.634732046245977], [13.562853322571641, -1.634643380014834], [13.562928818269143, -1.634593476079268]]]}}, {"type": "Feature", "properties": {"ID_BATI": 128, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006988818067370449", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562867202752557, -1.634509318300501], [13.562911036744481, -1.634556439841783], [13.562846415593015, -1.634616552540883], [13.56280258160092, -1.634569430999583], [13.562867202752557, -1.634509318300501]]]}}, {"type": "Feature", "properties": {"ID_BATI": 129, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.027096799112610096", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562828004263281, -1.63462284363743], [13.562829193993934, -1.634619274445924], [13.562877103298888, -1.634679355986469], [13.562836332376776, -1.63471207342519], [13.562858937256353, -1.634722780999714], [13.562860126987005, -1.634746575609767], [13.562841091298935, -1.634759662645309], [13.562883921597006, -1.634782267524778], [13.562845850220924, -1.634850082163502], [13.562741153936543, -1.634797734021398], [13.562732825823048, -1.634684709623625], [13.562828004263281, -1.63462284363743]]]}}, {"type": "Feature", "properties": {"ID_BATI": 130, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": "Mosquée  de Mingara", "USAGE_BATI": "Religieux", "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03188187591675669", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562582919779743, -1.634838184858439], [13.562636947440865, -1.63474830706713], [13.562848719470253, -1.634875608230978], [13.562794691809358, -1.634965486022287], [13.562582919779743, -1.634838184858439]]]}}, {"type": "Feature", "properties": {"ID_BATI": 131, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012311427476641256", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56249963864451, -1.6345514598072], [13.56245680834644, -1.634678760971048], [13.562386200898231, -1.634655005194128], [13.562429031196302, -1.634527704030292], [13.56249963864451, -1.6345514598072]]]}}, {"type": "Feature", "properties": {"ID_BATI": 132, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.020625389555800937", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562441146657648, -1.634673491617711], [13.562422241317563, -1.634725796391653], [13.562362745294024, -1.634704291804834], [13.5623461634097, -1.634746575609774], [13.562260274461266, -1.634712893669245], [13.562312850955552, -1.634578823608826], [13.562398739903983, -1.634612505549345], [13.562383057549141, -1.634652495554352], [13.562441146657648, -1.634673491617711]]]}}, {"type": "Feature", "properties": {"ID_BATI": 133, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00403356283296016", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56251867433258, -1.634707314503083], [13.562494879722578, -1.634769180489235], [13.562448719405552, -1.634751426521231], [13.562472514015553, -1.63468956053504], [13.56251867433258, -1.634707314503083]]]}}, {"type": "Feature", "properties": {"ID_BATI": 134, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010385210488387383", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562394942360358, -1.63433492885571], [13.562491310531016, -1.634396794841854], [13.562451493275205, -1.634458817875049], [13.562355125104375, -1.634396951888839], [13.562394942360358, -1.63433492885571]]]}}, {"type": "Feature", "properties": {"ID_BATI": 135, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011651361191179604", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562261692543984, -1.634267114217093], [13.562368768289275, -1.634295667749094], [13.562346750869892, -1.634378233071394], [13.562239675124658, -1.634349679539351], [13.562261692543984, -1.634267114217093]]]}}, {"type": "Feature", "properties": {"ID_BATI": 136, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006184452062868513", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562371147750127, -1.634193350925901], [13.562448480232945, -1.634236181223972], [13.562420932616874, -1.634285919975297], [13.562343600134056, -1.634243089677227], [13.562371147750127, -1.634193350925901]]]}}, {"type": "Feature", "properties": {"ID_BATI": 137, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0176667834590191", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562262882274467, -1.63454551115479], [13.562249795238815, -1.634558598190269], [13.56223313331543, -1.634555393974156], [13.5622180023841, -1.634647020169942], [13.562172462756166, -1.634639499864476], [13.56218769286636, -1.634547273086639], [13.562187884120078, -1.634546114939273], [13.562215293054237, -1.63438013861486], [13.562260832682114, -1.634387658920388], [13.562246576571908, -1.634473987588429], [13.562259313082963, -1.634478886246538], [13.562273589849042, -1.634502680856653], [13.562273589849042, -1.63452171654467], [13.562262882274467, -1.63454551115479]]]}}, {"type": "Feature", "properties": {"ID_BATI": 138, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008174263518884254", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562543658673235, -1.634493163012624], [13.562559586233988, -1.634501584481535], [13.562559671565396, -1.634501434224145], [13.562564660002977, -1.634504267164012], [13.562575515393291, -1.634510006795714], [13.562575342509035, -1.634510333772374], [13.562599576006733, -1.634524096005691], [13.562544848403661, -1.634620464176459], [13.562504943962324, -1.634597802394914], [13.562513309963379, -1.634583070958338], [13.56249987659072, -1.634575968255664], [13.562543658673235, -1.634493163012624]]]}}, {"type": "Feature", "properties": {"ID_BATI": 139, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.020673426961363293", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562524385038955, -1.634343256969199], [13.562655884089395, -1.634416726074337], [13.562601479575562, -1.634514102269412], [13.56246998052518, -1.634440633164339], [13.562524385038955, -1.634343256969199]]]}}, {"type": "Feature", "properties": {"ID_BATI": 140, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008447779290925246", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56198472328282, -1.634193826818042], [13.562052299975505, -1.63411673228148], [13.56210266193824, -1.634160876718049], [13.562035085245725, -1.634237971254659], [13.56198472328282, -1.634193826818042]]]}}, {"type": "Feature", "properties": {"ID_BATI": 142, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0067270358164270875", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562175080163286, -1.6342166696437], [13.562159236454534, -1.634312722128248], [13.56210382451036, -1.634303582013733], [13.562119668219282, -1.634207529529252], [13.562175080163286, -1.6342166696437]]]}}, {"type": "Feature", "properties": {"ID_BATI": 143, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015276206668815576", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56222076581463, -1.634123394772306], [13.562283121446228, -1.63414422884858], [13.562223277103385, -1.634323340787724], [13.562160921471786, -1.634302506711545], [13.56222076581463, -1.634123394772306]]]}}, {"type": "Feature", "properties": {"ID_BATI": 144, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010062313400616404", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562319273525588, -1.634282469145497], [13.562243556233227, -1.634255200541358], [13.562277987620064, -1.634159594203716], [13.562353704912425, -1.634186862807772], [13.562319273525588, -1.634282469145497]]]}}, {"type": "Feature", "properties": {"ID_BATI": 145, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015746308917211717", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562613855395227, -1.634139613268984], [13.562601479575562, -1.63420905536856], [13.562595317221565, -1.634207957127214], [13.562577684965563, -1.634287101689499], [13.562496563902982, -1.634269029097998], [13.562525773333052, -1.634137918957556], [13.562528192176671, -1.634124346556744], [13.562613855395227, -1.634139613268984]]]}}, {"type": "Feature", "properties": {"ID_BATI": 148, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.08035317180271086", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561502019403065, -1.634350388700175], [13.561750336966384, -1.634393446139822], [13.561754159389295, -1.634371401755913], [13.56175952794132, -1.634372332644946], [13.56176200573259, -1.634354678382117], [13.561819944553633, -1.634362810146341], [13.561817204426063, -1.634382333555547], [13.561906543059422, -1.634397824577426], [13.56190272063651, -1.634419868961507], [13.56188002699861, -1.634550745968964], [13.561479325765163, -1.634481265707622], [13.561480596653837, -1.634473936336456], [13.56141745977908, -1.634465085372759], [13.56143173654516, -1.634363244441713], [13.56149817527131, -1.634372558281772], [13.561502019403065, -1.634350388700175]]]}}, {"type": "Feature", "properties": {"ID_BATI": 149, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013182722667616326", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561134779811484, -1.634409881877386], [13.561162973632804, -1.634283751624188], [13.561243875307127, -1.63430183552782], [13.561215681485805, -1.634427965781073], [13.561134779811484, -1.634409881877386]]]}}, {"type": "Feature", "properties": {"ID_BATI": 150, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03774281894084343", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560623671587452, -1.634145285813589], [13.560795636659293, -1.634176797737668], [13.560793094755184, -1.634190669271796], [13.560833811389557, -1.634198236079948], [13.5608102213302, -1.634325173065569], [13.56059511805546, -1.634285198120717], [13.560618708114589, -1.634158261135095], [13.560621208752536, -1.63415872585535], [13.560623671587452, -1.634145285813589]]]}}, {"type": "Feature", "properties": {"ID_BATI": 151, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.032472601867125556", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561026276389555, -1.634164321501602], [13.561014905514128, -1.634334884635613], [13.560912062261252, -1.634328028418796], [13.560913673224377, -1.634303863972545], [13.560840678431248, -1.634297571317978], [13.560850196275169, -1.634187164327277], [13.560886571316644, -1.634190300106642], [13.560887315866808, -1.634169080423591], [13.560922576313828, -1.634170317632248], [13.560923433136907, -1.634157465284767], [13.561026276389555, -1.634164321501602]]]}}, {"type": "Feature", "properties": {"ID_BATI": 152, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.030676830422168132", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561163333343643, -1.634210958937328], [13.561123358398675, -1.634416544368212], [13.561006503334, -1.634393822550068], [13.561046478278968, -1.634188237119186], [13.561163333343643, -1.634210958937328]]]}}, {"type": "Feature", "properties": {"ID_BATI": 153, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.020095684432021154", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560264848867632, -1.633986337818391], [13.560237129672885, -1.634082695019679], [13.56015964591427, -1.63406040517122], [13.56015349009266, -1.634087226965], [13.560092323560355, -1.634073188744537], [13.5600992453181, -1.634043029657335], [13.560098169150137, -1.634042720074722], [13.560103843236789, -1.634022995868922], [13.560125888344885, -1.633946362873467], [13.560264848867632, -1.633986337818391]]]}}, {"type": "Feature", "properties": {"ID_BATI": 154, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007698643824760802", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560224873922891, -1.634154803657501], [13.560220305357632, -1.634186783613529], [13.560185702432477, -1.634181840338391], [13.560182279404387, -1.634200177988195], [13.560112563363248, -1.634187164327272], [13.560125888344885, -1.634115780496991], [13.560195604386024, -1.634128794158068], [13.560191635633942, -1.634150055330515], [13.560224873922891, -1.634154803657501]]]}}, {"type": "Feature", "properties": {"ID_BATI": 155, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00852468992472277", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560028806335993, -1.633849280864475], [13.5600543563001, -1.6337869638786], [13.560149534740333, -1.633825987039139], [13.560123984776226, -1.633888304024934], [13.560028806335993, -1.633849280864475]]]}}, {"type": "Feature", "properties": {"ID_BATI": 156, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011634503198927268", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.559835594102196, -1.633840714804827], [13.559951711799386, -1.633878786180893], [13.559927604238965, -1.633952314239759], [13.559811486542003, -1.633914242863622], [13.559835594102196, -1.633840714804827]]]}}, {"type": "Feature", "properties": {"ID_BATI": 157, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008389898799464208", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560053552730437, -1.633890207593769], [13.560040107505586, -1.633953129873591], [13.560005515782677, -1.633945738318684], [13.56000533469711, -1.633946475595685], [13.559981035599833, -1.633940507396349], [13.559951082986288, -1.633933150614103], [13.559970747487398, -1.633853088002017], [13.560024999198276, -1.633866412983598], [13.560020870179187, -1.633883223990321], [13.560053552730437, -1.633890207593769]]]}}, {"type": "Feature", "properties": {"ID_BATI": 158, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015534548202124984", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560040107505586, -1.633953129873591], [13.560029184591826, -1.634021960484798], [13.560052742085361, -1.634025599447235], [13.560044986670732, -1.63407580555218], [13.559927917189157, -1.634057721648509], [13.559932944257525, -1.63402517799539], [13.559935672603785, -1.634007515543594], [13.559935745375471, -1.634007526784793], [13.559946729342983, -1.633938311443209], [13.560040107505586, -1.633953129873591]]]}}, {"type": "Feature", "properties": {"ID_BATI": 159, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010586750840995227", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560412375450085, -1.634198585740083], [13.560317197009795, -1.63418145362078], [13.560332958426727, -1.634093890193348], [13.560428136866962, -1.634111022312654], [13.560412375450085, -1.634198585740083]]]}}, {"type": "Feature", "properties": {"ID_BATI": 160, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012866896757884206", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560563274451624, -1.634128109925938], [13.560554768570114, -1.634163267569811], [13.56055514311032, -1.634163369717209], [13.560551606865262, -1.634176335949352], [13.560536012244029, -1.634233516227645], [13.560421893294176, -1.634202392877742], [13.560441024160468, -1.63413224636725], [13.560504163076473, -1.634149466071571], [13.56051231281225, -1.634115780496985], [13.560563274451624, -1.634128109925938]]]}}, {"type": "Feature", "properties": {"ID_BATI": 161, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.047639605801791184", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.559455118287474, -1.632932697613402], [13.559668491942205, -1.632980754742792], [13.559652487102426, -1.633051816231724], [13.559635957323849, -1.633128765200187], [13.559378975535253, -1.633073561704914], [13.559404327565233, -1.632955543633949], [13.559447866308346, -1.632964896400954], [13.559455118287474, -1.632932697613402]]]}}, {"type": "Feature", "properties": {"ID_BATI": 162, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0525576502398937", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.559628343048757, -1.633671282309597], [13.559609718740944, -1.633722720873883], [13.55965877069832, -1.633735859791047], [13.55961692163595, -1.633892096290877], [13.559403721929698, -1.633834989226733], [13.559445570992239, -1.63367875272684], [13.55949587859476, -1.633692227977522], [13.559517936058, -1.633631307364672], [13.559628343048757, -1.633671282309597]]]}}, {"type": "Feature", "properties": {"ID_BATI": 163, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01011192090632394", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.55969687152566, -1.633728389373686], [13.559706739626336, -1.633674114819877], [13.559853314424345, -1.633700764783161], [13.559843446323669, -1.633755039337014], [13.55969687152566, -1.633728389373686]]]}}, {"type": "Feature", "properties": {"ID_BATI": 164, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0031075896910217125", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56021273867168, -1.633724582236086], [13.560266038598286, -1.633692221566384], [13.56028705946187, -1.633726844165486], [13.560233759535494, -1.633759204835192], [13.56021273867168, -1.633724582236086]]]}}, {"type": "Feature", "properties": {"ID_BATI": 168, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003295124840317294", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56190429750069, -1.633987512677211], [13.561938984581104, -1.634008915343888], [13.561904482396528, -1.634064832677496], [13.561869795316113, -1.634043430010812], [13.56190429750069, -1.633987512677211]]]}}, {"type": "Feature", "properties": {"ID_BATI": 169, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00817859602504177", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562019701359588, -1.634071983542929], [13.561957835373278, -1.634027963514319], [13.562008588639799, -1.633956634599259], [13.562070454626054, -1.634000654627874], [13.562019701359588, -1.634071983542929]]]}}, {"type": "Feature", "properties": {"ID_BATI": 170, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.05945610414163348", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561312763494698, -1.634160514364], [13.561310266431008, -1.634173322112358], [13.56131429625691, -1.63417285713251], [13.561312763494698, -1.634160514364], [13.561458386508264, -1.634142430460372], [13.561460076132164, -1.634156036377481], [13.561470759705514, -1.634154803657515], [13.561472388558116, -1.634168920380145], [13.561507433171869, -1.63416505338835], [13.56150502394405, -1.634144334029152], [13.56159681425521, -1.634133660737113], [13.561610672012648, -1.634252837451012], [13.561599519328015, -1.634254134274842], [13.561603846656228, -1.634295965107073], [13.56153786050578, -1.634302791260544], [13.561533975107636, -1.634265232411854], [13.56148790892513, -1.634270315576826], [13.561489795393529, -1.634289957042717], [13.561321329554403, -1.634306137377568], [13.561319672032482, -1.634288879647837], [13.561309908141595, -1.634289957042707], [13.561307050048981, -1.634264055578622], [13.561293965752668, -1.634294463146997], [13.561245186802182, -1.634284945302968], [13.561263032759657, -1.634220699855855], [13.561277309525735, -1.634160023600204], [13.561312763494698, -1.634160514364]]]}}, {"type": "Feature", "properties": {"ID_BATI": 171, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007921667903591879", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561731786577809, -1.634099347344552], [13.561763301165913, -1.634157742022416], [13.561677916981523, -1.634203822375807], [13.561646402393649, -1.63414542769794], [13.561731786577809, -1.634099347344552]]]}}, {"type": "Feature", "properties": {"ID_BATI": 172, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019368426940124483", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563088079351019, -1.634023204592265], [13.562986952258314, -1.634125521415619], [13.562909128211233, -1.634048602299282], [13.56301025530405, -1.633946285476092], [13.563088079351019, -1.634023204592265]]]}}, {"type": "Feature", "properties": {"ID_BATI": 174, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006785311207408085", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563059525819028, -1.634232597160852], [13.563101614715492, -1.634264464468169], [13.563038558998755, -1.634347745603412], [13.562996470102291, -1.634315878296086], [13.563059525819028, -1.634232597160852]]]}}, {"type": "Feature", "properties": {"ID_BATI": 175, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015212785116413762", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562960778187232, -1.634411056736264], [13.562929733940052, -1.634449551602877], [13.562910402579917, -1.634433961796219], [13.562909619775724, -1.63443485134638], [13.562888941637198, -1.634416654584462], [13.5628470757826, -1.634379812632408], [13.562935793846634, -1.634278996650375], [13.562998337839701, -1.63433403536431], [13.562943102832719, -1.634396802417992], [13.562960778187232, -1.634411056736264]]]}}, {"type": "Feature", "properties": {"ID_BATI": 176, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006881098127551377", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562857271633504, -1.633875678009935], [13.562909619775724, -1.633938733726668], [13.562857115426539, -1.633982322242835], [13.562804767284376, -1.633919266526213], [13.562857271633504, -1.633875678009935]]]}}, {"type": "Feature", "properties": {"ID_BATI": 177, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.018826784216589294", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563098786925538, -1.634427712963319], [13.563209431862333, -1.634514563289999], [13.563142265455667, -1.634600131451865], [13.56303162051887, -1.634513281125117], [13.563098786925538, -1.634427712963319]]]}}, {"type": "Feature", "properties": {"ID_BATI": 178, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004268684230174404", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56311187396119, -1.634594275233727], [13.563161842642103, -1.634633536340338], [13.563128113594814, -1.634676464218843], [13.563078144913733, -1.63463720311227], [13.56311187396119, -1.634594275233727]]]}}, {"type": "Feature", "properties": {"ID_BATI": 179, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014582316032721428", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563310949030665, -1.634591427681979], [13.563384322246293, -1.634652572028297], [13.563312938416061, -1.634738232624607], [13.563239565200433, -1.634677088278235], [13.563225171411887, -1.634665093454324], [13.563266226866062, -1.63461582690917], [13.56328062065478, -1.634627821733031], [13.563310949030665, -1.634591427681979]]]}}, {"type": "Feature", "properties": {"ID_BATI": 180, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014720677761537081", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "MultiPolygon", "coordinates": [[[[13.563278770323507, -1.634444488616903], [13.563278436231485, -1.634444964055596], [13.563276651635704, -1.634444369190299], [13.563277246501002, -1.634443774325069], [13.563278770323507, -1.634444488616903]]], [[[13.563278770323507, -1.634444488616903], [13.563324835721062, -1.634378934012663], [13.563388009349524, -1.634428340363854], [13.56340216820388, -1.634437230807352], [13.563337922756716, -1.634539547630544], [13.563259419003145, -1.634490254576118], [13.563286021515012, -1.634447887612844], [13.563278770323507, -1.634444488616903]]]]}}, {"type": "Feature", "properties": {"ID_BATI": 181, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004126305711688474", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563190396174264, -1.634424738637115], [13.563142212088906, -1.634392615913437], [13.563174334812459, -1.634344431828078], [13.56322251889776, -1.63437655455169], [13.563190396174264, -1.634424738637115]]]}}, {"type": "Feature", "properties": {"ID_BATI": 182, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009956781132510514", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563249310215213, -1.634346230559292], [13.563312290543024, -1.634386007608448], [13.563287965673794, -1.63442452198472], [13.563257021082336, -1.634473517587711], [13.563188462703636, -1.634430217558873], [13.563219407294868, -1.634381221955945], [13.563224985345983, -1.634384744935517], [13.563249310215213, -1.634346230559292]]]}}, {"type": "Feature", "properties": {"ID_BATI": 183, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0064557363485218955", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564161454210764, -1.634415339766119], [13.564226797137907, -1.634417979884342], [13.564223558143055, -1.63449814500911], [13.564158215215912, -1.634495504890758], [13.564161454210764, -1.634415339766119]]]}}, {"type": "Feature", "properties": {"ID_BATI": 184, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010342017625505105", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564528367097864, -1.634501714200554], [13.564509093463585, -1.634601651562838], [13.564428004045226, -1.634586012889196], [13.564447277679278, -1.634486075526984], [13.564528367097864, -1.634501714200554]]]}}, {"type": "Feature", "properties": {"ID_BATI": 186, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011372461078525522", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564024397256844, -1.634443179459875], [13.564129628031196, -1.634486644344978], [13.564098636440178, -1.634561676617984], [13.563993405665883, -1.634518211732877], [13.564024397256844, -1.634443179459875]]]}}, {"type": "Feature", "properties": {"ID_BATI": 187, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01727856248477474", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563959437971448, -1.63420975433519], [13.564031397320889, -1.634242862392739], [13.563957296456408, -1.634403918353197], [13.563885337106797, -1.634370810295761], [13.563959437971448, -1.63420975433519]]]}}, {"type": "Feature", "properties": {"ID_BATI": 188, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.021846526719682877", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564067941393148, -1.634275427458935], [13.564153473055796, -1.634317096730456], [13.564123988146719, -1.634377618385763], [13.56409767425896, -1.634434810815035], [13.564095716603049, -1.634433910109522], [13.564091498057167, -1.634444607136396], [13.564040815537851, -1.634424619663995], [13.564046146052533, -1.634411103001639], [13.563970090722139, -1.634376110408375], [13.564011953956426, -1.634285121950022], [13.564053831627007, -1.63430438961063], [13.564067941393148, -1.634275427458935]]]}}, {"type": "Feature", "properties": {"ID_BATI": 189, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015429292824717685", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564143608253119, -1.634181200803134], [13.564177116741234, -1.634183715884258], [13.564177324557024, -1.634181863612245], [13.564227621186262, -1.634187506648568], [13.564238832588956, -1.63418834815445], [13.564238801598776, -1.634188761036342], [13.564241404100644, -1.634189053024381], [13.564233475453022, -1.634259721405947], [13.564224985819692, -1.634335389876295], [13.564160906276072, -1.634328200464101], [13.564164247597605, -1.634298419120232], [13.564147891283085, -1.634296842607963], [13.564152058243906, -1.634253610390253], [13.564138251117242, -1.634252574054525], [13.564143608253119, -1.634181200803134]]]}}, {"type": "Feature", "properties": {"ID_BATI": 191, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004450297718837828", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564433426603784, -1.634160499492335], [13.564436281956887, -1.6342247449395], [13.564380094896194, -1.634227242142227], [13.564377239543091, -1.634162996695067], [13.564433426603784, -1.634160499492335]]]}}, {"type": "Feature", "properties": {"ID_BATI": 16, "STATUT_OCC": "Locataire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.011084990469411787", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56453193628937, -1.634138370504961], [13.564532650127603, -1.634236166352303], [13.564440533421134, -1.634236838737026], [13.564439819582903, -1.63413904288972], [13.56453193628937, -1.634138370504961]]]}}, {"type": "Feature", "properties": {"ID_BATI": 193, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011257936034281739", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564344196815966, -1.634593085503243], [13.564332343692001, -1.6346493878425], [13.564313510509862, -1.634645422961959], [13.564307077224328, -1.634675176907927], [13.564217427893482, -1.634655793268795], [13.56422711218687, -1.634611003412551], [13.564235693394096, -1.634570242677572], [13.564344196815966, -1.634593085503243]]]}}, {"type": "Feature", "properties": {"ID_BATI": 194, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01095193931581723", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564452257232404, -1.634465488063596], [13.564419420670504, -1.634554717851251], [13.56435775298388, -1.634532024142574], [13.564341341462864, -1.634525984702864], [13.56434141936768, -1.634525773005356], [13.564326202012126, -1.63451994907922], [13.564348479845705, -1.634461739255691], [13.56436294633437, -1.634467275813055], [13.564374178024764, -1.634436754915161], [13.564452257232404, -1.634465488063596]]]}}, {"type": "Feature", "properties": {"ID_BATI": 195, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005042164791560936", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564479112254958, -1.634604506916052], [13.564479826093361, -1.634674463069646], [13.564421253746957, -1.634675060746652], [13.564420539908724, -1.634605104593054], [13.564479112254958, -1.634604506916052]]]}}, {"type": "Feature", "properties": {"ID_BATI": 196, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007745066879880011", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "MultiPolygon", "coordinates": [[[[13.564352049037268, -1.63461021762242], [13.564352062108412, -1.634610914750219], [13.564351335199037, -1.63461093146077], [13.564352049037268, -1.63461021762242]]], [[[13.564352062108412, -1.634610914750219], [13.564413439131329, -1.63460950378419], [13.564412011454692, -1.634674463069635], [13.564404873071625, -1.634691595188821], [13.56439487933551, -1.63472371791243], [13.564354190552308, -1.634724431750721], [13.564352062108412, -1.634610914750219]]]]}}, {"type": "Feature", "properties": {"ID_BATI": 197, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009022229438577778", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564564059012866, -1.634695878218682], [13.564520847864232, -1.634636331148103], [13.5646015115924, -1.634577796407313], [13.56464472274098, -1.63463734347795], [13.564564059012866, -1.634695878218682]]]}}, {"type": "Feature", "properties": {"ID_BATI": 198, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008343477904313477", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564549782246957, -1.634483154404795], [13.564625632259265, -1.634499877242155], [13.56460683566246, -1.634585133235427], [13.56453098564998, -1.634568410397997], [13.564549782246957, -1.634483154404795]]]}}, {"type": "Feature", "properties": {"ID_BATI": 202, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01441487318573636", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56486244342301, -1.634552396719979], [13.564877061577704, -1.634459273660576], [13.564999841765655, -1.634478547294747], [13.564985223611018, -1.634571670354207], [13.56486244342301, -1.634552396719979]]]}}, {"type": "Feature", "properties": {"ID_BATI": 203, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009360894632043414", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56473538020532, -1.634456742387612], [13.564852449686896, -1.634461739255695], [13.56484816665693, -1.634536692277323], [13.564786776563041, -1.634533836924216], [13.564786062724806, -1.634518132481498], [13.56477249979713, -1.634513135613416], [13.564734752589288, -1.634508813414008], [13.564734666367087, -1.634455314710982], [13.56473538020532, -1.634456742387612]]]}}, {"type": "Feature", "properties": {"ID_BATI": 204, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007088691516030667", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56473538020532, -1.634456742387612], [13.56473661428305, -1.634420988951327], [13.564897559422548, -1.634426544187754], [13.56489632534499, -1.634462297624051], [13.56473538020532, -1.634456742387612]]]}}, {"type": "Feature", "properties": {"ID_BATI": 205, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007362734842681675", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564755372092748, -1.634421636402119], [13.564757891416832, -1.634381685282001], [13.56490707920716, -1.634391093088532], [13.564904559882848, -1.634431044208732], [13.564755372092748, -1.634421636402119]]]}}, {"type": "Feature", "properties": {"ID_BATI": 206, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014155830729549053", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564384171760935, -1.634311119374051], [13.564521923260202, -1.634334077957251], [13.564508379625352, -1.634415339766115], [13.564370628126085, -1.634392381182804], [13.564384171760935, -1.634311119374051]]]}}, {"type": "Feature", "properties": {"ID_BATI": 207, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011329441206061166", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564521923260202, -1.634334077957251], [13.564704443118103, -1.634320209419918], [13.564708254349966, -1.634370367953069], [13.564525734492067, -1.6343842364904], [13.564521923260202, -1.634334077957251]]]}}, {"type": "Feature", "properties": {"ID_BATI": 208, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007333774159292443", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564700402128494, -1.634273285944061], [13.564832462214383, -1.634277568973794], [13.564830999951198, -1.6343226554227], [13.564698939865309, -1.634318372392835], [13.564700402128494, -1.634273285944061]]]}}, {"type": "Feature", "properties": {"ID_BATI": 209, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008519391773098869", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564600464766272, -1.634172634743444], [13.56466974433772, -1.634173129597566], [13.564669030499317, -1.634273066959843], [13.564599750928041, -1.634272572105718], [13.564600464766272, -1.634172634743444]]]}}, {"type": "Feature", "properties": {"ID_BATI": 210, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009985369838767383", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564531222451137, -1.634274713620635], [13.564704046879854, -1.6342732551866], [13.564704443118103, -1.634320209419918], [13.564531618689387, -1.63432166785384], [13.564531222451137, -1.634274713620635]]]}}, {"type": "Feature", "properties": {"ID_BATI": 211, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008184902024384792", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564834603729253, -1.634378220174426], [13.564701352577458, -1.634369939029346], [13.564704443118103, -1.634320209419918], [13.564837694270068, -1.634328490564943], [13.564834603729253, -1.634378220174426]]]}}, {"type": "Feature", "properties": {"ID_BATI": 212, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006137499355978798", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565033050777231, -1.634296842607974], [13.565106576122332, -1.634311833212273], [13.56509329621042, -1.634376968017991], [13.56501977086532, -1.634361977413671], [13.565033050777231, -1.634296842607974]]]}}, {"type": "Feature", "properties": {"ID_BATI": 215, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0073619887079825275", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564728241822422, -1.63411410000277], [13.564723958792513, -1.634197619084097], [13.5646525066212, -1.634193954870161], [13.56465678965094, -1.634110435788838], [13.564728241822422, -1.63411410000277]]]}}, {"type": "Feature", "properties": {"ID_BATI": 216, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010145776356819442", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564728241822422, -1.63411410000277], [13.564728814663056, -1.634032756632563], [13.564830179701914, -1.634033470470968], [13.56482960686128, -1.634114813841053], [13.564728241822422, -1.63411410000277]]]}}, {"type": "Feature", "properties": {"ID_BATI": 217, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0067412702629022535", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564929544223503, -1.633911369925039], [13.56501610339592, -1.633898663991491], [13.565025198555759, -1.633960624767897], [13.564938639383342, -1.633973330701446], [13.564929544223503, -1.633911369925039]]]}}, {"type": "Feature", "properties": {"ID_BATI": 218, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.021774066680370015", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565137412915535, -1.633776236507352], [13.565159046254564, -1.633892452816446], [13.56518367065894, -1.633889240937603], [13.565190209518164, -1.633939372193205], [13.565197947424851, -1.633962766282702], [13.565176532275927, -1.633967763150851], [13.565169537363147, -1.633942068561276], [13.565147971516126, -1.633944881497934], [13.565078736428575, -1.633957769414615], [13.565070793636721, -1.633915099998268], [13.56505375208792, -1.633918508307997], [13.565045899866675, -1.633879247201427], [13.565063465770777, -1.633875734020584], [13.565048041381544, -1.633792872766995], [13.565137412915535, -1.633776236507352]]]}}, {"type": "Feature", "properties": {"ID_BATI": 219, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009529859852645496", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564709611243586, -1.633898439824519], [13.56470747834419, -1.633972785446415], [13.564685420140222, -1.633972152619328], [13.564627590621797, -1.633971332342409], [13.564629018298263, -1.633870681141842], [13.564696034737608, -1.633871631729559], [13.564695660158122, -1.633898039582279], [13.564709611243586, -1.633898439824519]]]}}, {"type": "Feature", "properties": {"ID_BATI": 220, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004852721739784465", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560069257172984, -1.629898646884775], [13.560065687981478, -1.629930769608389], [13.560043083101903, -1.629972410175982], [13.560006201456247, -1.629964082062432], [13.56001603425625, -1.62990268940683], [13.56003622145181, -1.629881469498172], [13.560072826364491, -1.629897457154359], [13.560069257172984, -1.629897457154354], [13.560069257172984, -1.629898646884775]]]}}, {"type": "Feature", "properties": {"ID_BATI": 222, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0054181574085843745", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560497560153976, -1.629979548559053], [13.560461868238974, -1.630047363197663], [13.56041101951854, -1.630020600713246], [13.560446711433542, -1.629952786074622], [13.560497560153976, -1.629979548559053]]]}}, {"type": "Feature", "properties": {"ID_BATI": 223, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012415949861900298", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560077585286479, -1.630372159624927], [13.560179902109724, -1.630359072589435], [13.560192313640414, -1.630456108193179], [13.560089996817114, -1.630469195228727], [13.560077585286479, -1.630372159624927]]]}}, {"type": "Feature", "properties": {"ID_BATI": 225, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0020585868344001937", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56036550006809, -1.629883180388271], [13.560410709827238, -1.62990935445936], [13.560394663275417, -1.629937071230698], [13.560349453516267, -1.629910897159728], [13.56036550006809, -1.629883180388271]]]}}, {"type": "Feature", "properties": {"ID_BATI": 226, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0019542345901660155", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56042736605417, -1.629899836615316], [13.560463785480069, -1.629917418406998], [13.560446711433542, -1.629952786074622], [13.560410292007816, -1.629935204282907], [13.56042736605417, -1.629899836615316]]]}}, {"type": "Feature", "properties": {"ID_BATI": 227, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00506112624182133", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560348843841098, -1.629946236104903], [13.560396808961684, -1.629965576879386], [13.560367065699268, -1.630039340170532], [13.56031910057851, -1.630019999396097], [13.560348843841098, -1.629946236104903]]]}}, {"type": "Feature", "properties": {"ID_BATI": 228, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008173385806242004", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560658173771856, -1.629956943679474], [13.560725988410525, -1.630002153438616], [13.560680778651431, -1.630069968077237], [13.560612964012705, -1.630024758318092], [13.560658173771856, -1.629956943679474]]]}}, {"type": "Feature", "properties": {"ID_BATI": 229, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019969909772796928", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560843176865035, -1.629929877310522], [13.56082057198546, -1.629968543551915], [13.560792836811117, -1.629947852231337], [13.560767353723692, -1.62998759649628], [13.560769651519934, -1.629994777109456], [13.56076869973549, -1.630006198522274], [13.560759895729802, -1.630012623067049], [13.560746808694377, -1.630011909228646], [13.560734197550914, -1.630000963708077], [13.560711354725356, -1.629986686941998], [13.560690177522417, -1.629973124014328], [13.560686132438718, -1.629967651253927], [13.560685539586359, -1.629960717115695], [13.560690875504747, -1.629952395041133], [13.560768818708596, -1.629830832246178], [13.560839010795235, -1.629875837760615], [13.560852694708956, -1.62987752916843], [13.560852694708956, -1.629887641877591], [13.560844366595518, -1.629909651891914], [13.560843176865035, -1.629929877310522]]]}}, {"type": "Feature", "properties": {"ID_BATI": 230, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.018837435989809456", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561517040221988, -1.630172165927496], [13.561488531683153, -1.630217386368029], [13.561439412129403, -1.630186419692783], [13.561391404680705, -1.630158840945859], [13.561468499217371, -1.630024639345091], [13.561546928131008, -1.630069694252992], [13.561495766143821, -1.630158754008621], [13.561517040221988, -1.630172165927496]]]}}, {"type": "Feature", "properties": {"ID_BATI": 231, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016261364374658378", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561415199290934, -1.630230224775975], [13.56154178661643, -1.630298753252926], [13.561521799143975, -1.630344438904279], [13.561498004533746, -1.630376799573987], [13.561427572488128, -1.630333969275789], [13.561421861781753, -1.630348246041812], [13.561374272561523, -1.630321596078594], [13.561414247506491, -1.630229272991534], [13.561414247506493, -1.630228321207198], [13.561415199290934, -1.630230224775975]]]}}, {"type": "Feature", "properties": {"ID_BATI": 232, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01234009033648763", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561748323831694, -1.630178828418305], [13.561823841644639, -1.630137187755059], [13.561879996924347, -1.630239028686103], [13.561804479111402, -1.63028066934931], [13.561748323831694, -1.630178828418305]]]}}, {"type": "Feature", "properties": {"ID_BATI": 233, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012269436983834021", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561853971900291, -1.630353004963868], [13.561808604351995, -1.630283441389853], [13.561909175395728, -1.630217851578773], [13.561954542944022, -1.630287415152857], [13.561853971900291, -1.630353004963868]]]}}, {"type": "Feature", "properties": {"ID_BATI": 234, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003816502624063287", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562048135918474, -1.630230224775975], [13.56210905012017, -1.630183587340291], [13.56213362863025, -1.630215689884035], [13.562072714428552, -1.63026232731971], [13.562048135918474, -1.630230224775975]]]}}, {"type": "Feature", "properties": {"ID_BATI": 235, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007090842312457971", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56137141720842, -1.630155985592636], [13.561317355854271, -1.630128954915568], [13.561359995795442, -1.630043675033106], [13.561414057149591, -1.630070705710131], [13.56137141720842, -1.630155985592636]]]}}, {"type": "Feature", "properties": {"ID_BATI": 236, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006076710759475828", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561312049656294, -1.630018274286893], [13.561357645823136, -1.630038607712721], [13.561317355854271, -1.630128954915568], [13.561271759687429, -1.630108621489794], [13.561312049656294, -1.630018274286893]]]}}, {"type": "Feature", "properties": {"ID_BATI": 237, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006356891268359505", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561410973204772, -1.630227362936072], [13.561398466298328, -1.630256843501462], [13.561398764193711, -1.630256989280106], [13.561396060794097, -1.630262513618614], [13.561369156720446, -1.630317491508325], [13.561313239386779, -1.630290127706758], [13.561342846860214, -1.630229625478599], [13.561370394091002, -1.630243106038278], [13.56138224375593, -1.63021517468513], [13.561410973204772, -1.630227362936072]]]}}, {"type": "Feature", "properties": {"ID_BATI": 238, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009667687869799556", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561197835527992, -1.630266333096757], [13.561219757372612, -1.630190083201911], [13.561314935812845, -1.630217447003468], [13.561293013968282, -1.630293696898313], [13.561197835527992, -1.630266333096757]]]}}, {"type": "Feature", "properties": {"ID_BATI": 239, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0014211523038509767", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561400684578643, -1.630005782116604], [13.56143280730231, -1.630022438343638], [13.56141811380894, -1.63005077579498], [13.561385991085444, -1.630034119567943], [13.561400684578643, -1.630005782116604]]]}}, {"type": "Feature", "properties": {"ID_BATI": 240, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013877505109689083", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561381648890574, -1.630581016814806], [13.56141104634662, -1.630601368899598], [13.561419236355846, -1.630589815136436], [13.561475637600383, -1.630629795765342], [13.561409012692309, -1.630723784475148], [13.561352611447717, -1.630683803846117], [13.56135664978541, -1.630678106905568], [13.561328111017986, -1.630658349297501], [13.561381648890574, -1.630581016814806]]]}}, {"type": "Feature", "properties": {"ID_BATI": 243, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0069438018307380845", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56096286375373, -1.630813014262861], [13.561048524349815, -1.630852275369417], [13.561023570733937, -1.630906719622093], [13.560937910137852, -1.630867458515526], [13.56096286375373, -1.630813014262861]]]}}, {"type": "Feature", "properties": {"ID_BATI": 245, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01573615543139167", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561682650707837, -1.630509632984627], [13.561584264151179, -1.630458523085057], [13.561637440948687, -1.630356157749697], [13.561735827505402, -1.630407267649338], [13.561682650707837, -1.630509632984627]]]}}, {"type": "Feature", "properties": {"ID_BATI": 246, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0157267510966165", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.560905756689579, -1.630379952359811], [13.561042575697229, -1.630433490232353], [13.56101087425543, -1.630514505028483], [13.560874055247552, -1.63046096715584], [13.560905756689579, -1.630379952359811]]]}}, {"type": "Feature", "properties": {"ID_BATI": 247, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004707576880496345", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56070945115647, -1.630489407566072], [13.56065128894511, -1.630485177587047], [13.560656047867042, -1.630419742409409], [13.560714210078629, -1.630423972388432], [13.56070945115647, -1.630489407566072]]]}}, {"type": "Feature", "properties": {"ID_BATI": 248, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011185641293920344", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561232337712568, -1.630161339379864], [13.561233765389263, -1.630159911703288], [13.561230910035931, -1.630182754528964], [13.561210208725244, -1.630189179073682], [13.561208781048606, -1.630202028163007], [13.561199501150668, -1.630202028163012], [13.561188793576093, -1.630256993712287], [13.56110812984815, -1.630243430784623], [13.561120978937595, -1.630149204128713], [13.561232337712568, -1.630161339379864]]]}}, {"type": "Feature", "properties": {"ID_BATI": 249, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00896997385151335", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561150246307989, -1.630139924230832], [13.561160803170594, -1.63006969814392], [13.561262318921194, -1.630084958681544], [13.561251762058475, -1.630155184768515], [13.561150246307989, -1.630139924230832]]]}}, {"type": "Feature", "properties": {"ID_BATI": 250, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006003098697376663", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561175230648473, -1.630051408281426], [13.561175944486706, -1.630049980604841], [13.561201642665537, -1.630005008791722], [13.561278023363968, -1.630029993132376], [13.561262318921194, -1.630084958681544], [13.561228460566895, -1.630079868863559], [13.561227340844425, -1.630070681915523], [13.561175230648473, -1.630051408281426]]]}}, {"type": "Feature", "properties": {"ID_BATI": 251, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0135963592609261", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "MultiPolygon", "coordinates": [[[[13.562467569003333, -1.629535793452534], [13.562537947966463, -1.629628459087594], [13.562458236022735, -1.62968794561272], [13.562395180306169, -1.629588008250501], [13.562467569003333, -1.629535793452534]]], [[[13.5624665641364, -1.629534470377912], [13.562467753866883, -1.629535660108323], [13.562467569003333, -1.629535793452534], [13.5624665641364, -1.629534470377912]]]]}}, {"type": "Feature", "properties": {"ID_BATI": 252, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03552306082175928", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562430872221228, -1.629681996960244], [13.562498960176413, -1.629777320097439], [13.562460311134203, -1.629804926556111], [13.562478651798301, -1.629829380774994], [13.56242154473415, -1.629872211072952], [13.562402208016522, -1.629846428782964], [13.562332397905948, -1.629896293147682], [13.562264309950763, -1.629800970010484], [13.562284863990612, -1.629786288553422], [13.562270258603348, -1.629764088364992], [13.562360678121593, -1.629704601839697], [13.562373001417086, -1.629723333248825], [13.562430872221228, -1.629681996960244]]]}}, {"type": "Feature", "properties": {"ID_BATI": 253, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016237347299582323", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562552224732542, -1.629643925584111], [13.562625717490391, -1.629749487908946], [13.562541517157968, -1.629808108393611], [13.562468024400118, -1.629702546068698], [13.562552224732542, -1.629643925584111]]]}}, {"type": "Feature", "properties": {"ID_BATI": 254, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01735504825358803", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563181592168576, -1.629755760251448], [13.563139951600931, -1.62980097001047], [13.563118364099921, -1.62978108678589], [13.563114967260333, -1.629784313783489], [13.56305561831249, -1.629721841206788], [13.563160177019427, -1.629622510435062], [13.56321952596744, -1.629684983011878], [13.563163025010113, -1.629738658921217], [13.563181592168576, -1.629755760251448]]]}}, {"type": "Feature", "properties": {"ID_BATI": 255, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011576494744420051", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563304134410373, -1.630397024992483], [13.563255504072574, -1.630365732427382], [13.563343544129737, -1.630228913419565], [13.56339217446754, -1.630260205984605], [13.563304134410373, -1.630397024992483]]]}}, {"type": "Feature", "properties": {"ID_BATI": 256, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01046186325752642", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562999563401604, -1.629887820337215], [13.563070947231608, -1.629943737670821], [13.563013123953567, -1.63001755462176], [13.562941740123335, -1.629961637288197], [13.562999563401604, -1.629887820337215]]]}}, {"type": "Feature", "properties": {"ID_BATI": 257, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010184946930641309", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562793740024574, -1.629996085812987], [13.56285679574114, -1.629925891713291], [13.562922057282549, -1.629984516487692], [13.562859001565812, -1.630054710587388], [13.562793740024574, -1.629996085812987]]]}}, {"type": "Feature", "properties": {"ID_BATI": 258, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015332237689537578", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563200627856418, -1.630162648083457], [13.563092362380758, -1.630275672481212], [13.563050361924127, -1.630235440464841], [13.563060280639775, -1.6302250857617], [13.563029306664191, -1.630194770806899], [13.563084034267264, -1.63013885347339], [13.563114407120281, -1.630168580095352], [13.563158627400014, -1.630122416067082], [13.563200627856418, -1.630162648083457]]]}}, {"type": "Feature", "properties": {"ID_BATI": 259, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.028852932891011006", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563358862013445, -1.629948496592874], [13.563454467021074, -1.630021053964748], [13.563343395516881, -1.630167407005443], [13.563247790509251, -1.630094849633613], [13.56328005519174, -1.630052336169628], [13.563267036409968, -1.630042235390756], [13.563320574282557, -1.629973231021608], [13.563332857624005, -1.629982761200208], [13.563358862013445, -1.629948496592874]]]}}, {"type": "Feature", "properties": {"ID_BATI": 260, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0034013674947666003", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563326739289721, -1.629921132791364], [13.563285431846737, -1.629890152208977], [13.56331755457029, -1.629847321910917], [13.563358862013445, -1.629878302493188], [13.563326739289721, -1.629921132791364]]]}}, {"type": "Feature", "properties": {"ID_BATI": 261, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008175130674079992", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563918035349843, -1.629868784649204], [13.563869055346856, -1.629818930003348], [13.563936869985412, -1.629752305095159], [13.563985849988399, -1.629802159741019], [13.563918035349843, -1.629868784649204]]]}}, {"type": "Feature", "properties": {"ID_BATI": 262, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010299803465229343", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563881153704187, -1.629583249328448], [13.563809769873956, -1.629628459087597], [13.563776176262365, -1.629575416542936], [13.563777449524366, -1.629574610143614], [13.56376574984546, -1.629554695796462], [13.563860928285521, -1.629498778462845], [13.56388448644202, -1.62953887745249], [13.56386157608006, -1.629552337290197], [13.563881153704187, -1.629583249328448]]]}}, {"type": "Feature", "properties": {"ID_BATI": 263, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011205537207180169", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563517096170244, -1.629797400819029], [13.563470424524837, -1.629750152980309], [13.56356798242598, -1.62965378480965], [13.563614654071557, -1.629701032648256], [13.563517096170244, -1.629797400819029]]]}}, {"type": "Feature", "properties": {"ID_BATI": 264, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01254135212006513", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564056044088149, -1.629570162293026], [13.564002424856085, -1.629507869361653], [13.564096413565892, -1.629426967687492], [13.564150032797784, -1.629489260618761], [13.564056044088149, -1.629570162293026]]]}}, {"type": "Feature", "properties": {"ID_BATI": 265, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008436372211086564", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563904948314246, -1.629309611312814], [13.56396205537834, -1.629396461639487], [13.563906939043761, -1.629432702517185], [13.56384983197961, -1.629345852190399], [13.563904948314246, -1.629309611312814]]]}}, {"type": "Feature", "properties": {"ID_BATI": 266, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005736873929135617", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563285098722135, -1.628686192529306], [13.563222297925904, -1.62868112794899], [13.56322824657832, -1.628607364657802], [13.563291047374719, -1.6286124292381], [13.563285098722135, -1.628686192529306]]]}}, {"type": "Feature", "properties": {"ID_BATI": 267, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005075059571213205", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56424402150759, -1.628702848756349], [13.56432611291217, -1.628719504983332], [13.564316321456545, -1.628767762871865], [13.56423423005191, -1.628751106644806], [13.56424402150759, -1.628702848756349]]]}}, {"type": "Feature", "properties": {"ID_BATI": 268, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006962962563964538", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563954916995328, -1.629680807229766], [13.56403819813056, -1.629767657556441], [13.564004252719826, -1.629800207950276], [13.563920971584594, -1.629713357623531], [13.563954916995328, -1.629680807229766]]]}}, {"type": "Feature", "properties": {"ID_BATI": 269, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009460433056641342", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564440327040472, -1.630847932853093], [13.564536695211132, -1.630849122583647], [13.564535710356438, -1.630928895808716], [13.564439342185779, -1.630927706078291], [13.564440327040472, -1.630847932853093]]]}}, {"type": "Feature", "properties": {"ID_BATI": 270, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008237822894827695", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564461742189394, -1.630594520256003], [13.5644653113809, -1.63068137058263], [13.564388353335858, -1.630684533242115], [13.564384784144295, -1.630597682915371], [13.564461742189394, -1.630594520256003]]]}}, {"type": "Feature", "properties": {"ID_BATI": 271, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009228801089862827", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564446275693058, -1.630437475829631], [13.564545023324627, -1.630445803943126], [13.56453866260506, -1.630521223905766], [13.564439914973093, -1.630512895792148], [13.564446275693058, -1.630437475829631]]]}}, {"type": "Feature", "properties": {"ID_BATI": 272, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007015208044851898", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56454621305528, -1.630724200880814], [13.564636632573524, -1.630769410639854], [13.564611410286716, -1.630819855213254], [13.564520990768585, -1.6307746454541], [13.56454621305528, -1.630724200880814]]]}}, {"type": "Feature", "properties": {"ID_BATI": 273, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.022566611010645284", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564593802275285, -1.631110863294281], [13.564742819063156, -1.631127268812178], [13.56472943155268, -1.631248872032592], [13.564580414764805, -1.63123246651464], [13.564593802275285, -1.631110863294281]]]}}, {"type": "Feature", "properties": {"ID_BATI": 274, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014836787286377513", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564271385309098, -1.631014495123502], [13.564397496742401, -1.630982372399891], [13.564420367906735, -1.631072162897221], [13.564294256473431, -1.631104285620828], [13.564271385309098, -1.631014495123502]]]}}, {"type": "Feature", "properties": {"ID_BATI": 275, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008047984540800098", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564489105991129, -1.631110863294288], [13.564561132985261, -1.631106124676132], [13.564567081637847, -1.631196544194435], [13.564495054643546, -1.631201282812462], [13.564489105991129, -1.631110863294288]]]}}, {"type": "Feature", "properties": {"ID_BATI": 276, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015352301719773096", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563979901335813, -1.631264338529086], [13.564085787350564, -1.631215559578432], [13.564130568276425, -1.631312766954007], [13.564024682261618, -1.631361545904672], [13.563979901335813, -1.631264338529086]]]}}, {"type": "Feature", "properties": {"ID_BATI": 277, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007600390533716563", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56416549929429, -1.631279805025661], [13.564248780429523, -1.631276235834085], [13.564251953367375, -1.631350271049828], [13.564168672232142, -1.631353840241389], [13.56416549929429, -1.631279805025661]]]}}, {"type": "Feature", "properties": {"ID_BATI": 278, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02199924172877436", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564308266954583, -1.631114432485794], [13.564319893838558, -1.631164261988552], [13.564383597070389, -1.631146508628889], [13.564405824855896, -1.631226267153003], [13.564260677734524, -1.631266717990009], [13.564259522716954, -1.6312625735149], [13.564239262585431, -1.631238164458017], [13.56422974474151, -1.631217939039517], [13.56421308851435, -1.63117748820235], [13.5642455649986, -1.631168296744534], [13.564236883124522, -1.631131088712834], [13.564308266954583, -1.631114432485794]]]}}, {"type": "Feature", "properties": {"ID_BATI": 279, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008415695453705848", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564424377562261, -1.631071864147429], [13.564431847034086, -1.631103584209933], [13.564472535527159, -1.631096879986613], [13.56448434706914, -1.631168565223613], [13.564423779566482, -1.631178544901787], [13.564410583777828, -1.631181652259105], [13.564386813728106, -1.631080709716346], [13.564424377562261, -1.631071864147429]]]}}, {"type": "Feature", "properties": {"ID_BATI": 280, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01093850880111495", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564558951844504, -1.631270605559223], [13.564567635001595, -1.631297032558626], [13.564569889918573, -1.63129656478332], [13.564574015086864, -1.631316450209677], [13.564583689566064, -1.631363086160882], [13.56447185489884, -1.631386285905652], [13.56445805525135, -1.631319764528086], [13.564523570131827, -1.631306173675223], [13.564516469792636, -1.631284563947699], [13.564558951844504, -1.631270605559223]]]}}, {"type": "Feature", "properties": {"ID_BATI": 281, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008884723437347565", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564599275035675, -1.631498061086398], [13.564592705918528, -1.631427771532232], [13.56469454684958, -1.631418253688201], [13.564701115966727, -1.631488543242361], [13.564599275035675, -1.631498061086398]]]}}, {"type": "Feature", "properties": {"ID_BATI": 282, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012523981188243489", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564830558645554, -1.631617034136753], [13.564813909244549, -1.631623114787603], [13.564791173477886, -1.631560862093292], [13.564807822878834, -1.631554781442452], [13.564794306765634, -1.631517773037329], [13.56487434072801, -1.631488543242375], [13.56491059260776, -1.631587804341731], [13.564830558645554, -1.631617034136753]]]}}, {"type": "Feature", "properties": {"ID_BATI": 283, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.022300487947084183", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564983795934154, -1.631577535084042], [13.564999708102107, -1.631618452087022], [13.565019011957133, -1.63161084753812], [13.565048204047343, -1.631684950536112], [13.564902894260001, -1.631742193785611], [13.564873702170019, -1.631668090787579], [13.564879987518964, -1.631665614741002], [13.564863871099476, -1.631624172519703], [13.564983795934154, -1.631577535084042]]]}}, {"type": "Feature", "properties": {"ID_BATI": 284, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01017211849790765", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56494762812696, -1.631814529400181], [13.56503233693883, -1.631859263267125], [13.564992036714841, -1.631935576457296], [13.564907327902972, -1.631890842590332], [13.56494762812696, -1.631814529400181]]]}}, {"type": "Feature", "properties": {"ID_BATI": 285, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013655079476034735", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56510086541573, -1.632029632675091], [13.56500674023573, -1.631980370898697], [13.565055179764386, -1.631887816799186], [13.565149304944384, -1.631937078575615], [13.56510086541573, -1.632029632675091]]]}}, {"type": "Feature", "properties": {"ID_BATI": 286, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.025091733321953507", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565536732660064, -1.631635992801704], [13.565579612970055, -1.631790734790169], [13.565504789474744, -1.631811469011782], [13.565452872197682, -1.63181007229395], [13.565452872197682, -1.631804361819554], [13.565432205719048, -1.631808984584554], [13.565414612041025, -1.631697790884971], [13.56546483700123, -1.631688520767512], [13.565461030018412, -1.631650994792897], [13.565536732660064, -1.631635992801704]]]}}, {"type": "Feature", "properties": {"ID_BATI": 287, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008811155815050006", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564962856677425, -1.631999175574261], [13.565112286828537, -1.632039150519116], [13.565100322949434, -1.632083872638764], [13.564950892798322, -1.632043897693791], [13.564962856677425, -1.631999175574261]]]}}, {"type": "Feature", "properties": {"ID_BATI": 288, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005668725039850687", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564920026379184, -1.632088643308013], [13.564934873973812, -1.632037645048288], [13.565018154187328, -1.632061891186423], [13.5650033065927, -1.632112889446089], [13.564920026379184, -1.632088643308013]]]}}, {"type": "Feature", "properties": {"ID_BATI": 289, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019323479909187518", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565190834003545, -1.632220419150086], [13.565188030132276, -1.632242324395175], [13.565210841852945, -1.632245244295578], [13.56520677604766, -1.632277008399463], [13.565227954614102, -1.632279719255954], [13.565218015446249, -1.632357369005096], [13.56519683687975, -1.632354658148583], [13.565195613302421, -1.63236421734576], [13.565087540434092, -1.63235038401865], [13.565102768984616, -1.632231410968298], [13.565144691608396, -1.632236777064121], [13.565147495479835, -1.632214871819031], [13.565190834003545, -1.632220419150086]]]}}, {"type": "Feature", "properties": {"ID_BATI": 290, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0110133468245107", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565296925007772, -1.632245136091286], [13.565297656819553, -1.632295631103827], [13.565335956163153, -1.632295180523265], [13.565336861715025, -1.632372152431748], [13.565245536644852, -1.632373226844316], [13.56524463109298, -1.632296254935916], [13.565259591933739, -1.632296078925954], [13.565258861626546, -1.632245687734381], [13.565296925007772, -1.632245136091286]]]}}, {"type": "Feature", "properties": {"ID_BATI": 291, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.033367575860064246", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564917171026082, -1.632357998293974], [13.565018599181542, -1.632363794188508], [13.565003370631246, -1.632630293821202], [13.56490194247556, -1.632624497926535], [13.564917171026082, -1.632357998293974]]]}}, {"type": "Feature", "properties": {"ID_BATI": 292, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.022258315866404838", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56464496068702, -1.632123859330936], [13.564642105333748, -1.632184773532679], [13.564620730731747, -1.632183771598248], [13.564618347428052, -1.632291616086888], [13.564521228714796, -1.63228946981696], [13.564525035852341, -1.63211719684017], [13.564622154565598, -1.632119343109927], [13.564622078463628, -1.632122786726714], [13.56464496068702, -1.632123859330936]]]}}, {"type": "Feature", "properties": {"ID_BATI": 293, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01413797601031256", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564697308829013, -1.631945875647651], [13.564706082024884, -1.632024318338672], [13.564561410795761, -1.632040498673516], [13.564552637600059, -1.63196205598252], [13.564697308829013, -1.631945875647651]]]}}, {"type": "Feature", "properties": {"ID_BATI": 294, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013818076395022217", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564798197975847, -1.631909707840407], [13.564828655076667, -1.632072462973273], [13.564761988122031, -1.632084938660689], [13.56473153102121, -1.631922183527823], [13.564798197975847, -1.631909707840407]]]}}, {"type": "Feature", "properties": {"ID_BATI": 295, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011893109906162136", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564424146705676, -1.631921129253221], [13.564540264402694, -1.63190780427157], [13.56454969262245, -1.631989964472431], [13.564433574925317, -1.632003289454069], [13.564424146705676, -1.631921129253221]]]}}, {"type": "Feature", "properties": {"ID_BATI": 296, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0057475168924022", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564454149626215, -1.632000928422829], [13.564512086662548, -1.631990719292098], [13.564525865824523, -1.632068916333313], [13.56446792878819, -1.63207912546409], [13.564454149626215, -1.632000928422829]]]}}, {"type": "Feature", "properties": {"ID_BATI": 297, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005947668855735538", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564414628861584, -1.632130521821746], [13.56448410912293, -1.6321314736062], [13.564483156267215, -1.632201032081694], [13.564413676005813, -1.632200080297358], [13.564414628861584, -1.632130521821746]]]}}, {"type": "Feature", "properties": {"ID_BATI": 298, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013704394174163347", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564361615384598, -1.632019151873002], [13.564345148600239, -1.632021066615433], [13.564345140975377, -1.632021001041499], [13.564323829486966, -1.632023393147275], [13.564313739714976, -1.631933502450528], [13.564334693240994, -1.631931150524162], [13.564332682459394, -1.631913857803277], [13.564417484214857, -1.631903997134031], [13.564429950355875, -1.632011205946242], [13.564361615384598, -1.632019151873002]]]}}, {"type": "Feature", "properties": {"ID_BATI": 299, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016144492956206586", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56503233693883, -1.632129570037314], [13.565026626232395, -1.632258060931681], [13.5649678163702, -1.632255447159998], [13.564942865452224, -1.632254338230324], [13.564942866570107, -1.632254313078195], [13.564907507229236, -1.632252705835413], [13.564910508535263, -1.632186677101459], [13.564945801314991, -1.632188281318697], [13.564948576158656, -1.632125847336059], [13.56503233693883, -1.632129570037314]]]}}, {"type": "Feature", "properties": {"ID_BATI": 300, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.049301440751197786", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564254491135957, -1.632029156782885], [13.564254998173169, -1.632043142556085], [13.564278000210606, -1.632041815515442], [13.564280712796176, -1.632088833664904], [13.564256704862544, -1.632090218738034], [13.564257074930596, -1.632100426450337], [13.564302413480618, -1.632098779811998], [13.564303335691022, -1.632124206330445], [13.564305483596513, -1.632124141242402], [13.564306934456567, -1.632172019621688], [13.564187580692533, -1.632175636402445], [13.56418657013677, -1.632142288063], [13.563959210181395, -1.632150534324405], [13.563957786416495, -1.632111279307937], [13.563955202530678, -1.632040007125113], [13.564254491135957, -1.632029156782885]]]}}, {"type": "Feature", "properties": {"ID_BATI": 301, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.031594851522514365", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56381866905815, -1.631943258240647], [13.563832245326068, -1.631986702297804], [13.56385393267027, -1.631980330243092], [13.563905471795579, -1.632155744108388], [13.563785035385763, -1.632191130063917], [13.563733496260397, -1.6320157161985], [13.563774067342933, -1.632003795828943], [13.563760800566456, -1.631961342144276], [13.56381866905815, -1.631943258240647]]]}}, {"type": "Feature", "properties": {"ID_BATI": 302, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03341488822211104", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563559484932739, -1.63207283321008], [13.563565743774234, -1.632093062679814], [13.563479375489578, -1.632119784359024], [13.563468584693453, -1.632084906963651], [13.563411385765164, -1.632102603869605], [13.563393697322454, -1.632045432296202], [13.563730453391202, -1.631941242573298], [13.563748141833912, -1.631998414146716], [13.563744876593887, -1.631999424386715], [13.56374872296476, -1.632011242373037], [13.563559484932739, -1.63207283321008]]]}}, {"type": "Feature", "properties": {"ID_BATI": 303, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.028985383367532633", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56392273106161, -1.632352454884091], [13.563817764863018, -1.632416152320907], [13.563753567004937, -1.632310361484538], [13.5637656225926, -1.63230304570055], [13.563746333443476, -1.63226605592069], [13.56389371725811, -1.632189199330184], [13.563927899496322, -1.632254748798465], [13.563878934318836, -1.632280282786726], [13.56392273106161, -1.632352454884091]]]}}, {"type": "Feature", "properties": {"ID_BATI": 304, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004395015196653549", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563963340287273, -1.632179253183205], [13.563991370337874, -1.632242546845928], [13.563944188967412, -1.632263441452885], [13.563916158916811, -1.632200147790114], [13.563963340287273, -1.632179253183205]]]}}, {"type": "Feature", "properties": {"ID_BATI": 305, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.04571336228170112", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563502533335736, -1.632361261392244], [13.563521990131164, -1.632441250440419], [13.56350580528715, -1.63244518729437], [13.563513375815148, -1.632476100283778], [13.563444332252686, -1.63249300891141], [13.563428611995732, -1.632428817862326], [13.563366531909084, -1.632439335562886], [13.56339675557871, -1.632553082532062], [13.56332678687886, -1.632571673892181], [13.563294850195689, -1.632451479985436], [13.563292781650716, -1.632451830441485], [13.563288978147625, -1.632429380496099], [13.563275247753552, -1.63234833768228], [13.56349406298773, -1.632311265679793], [13.563502533335736, -1.632361261392244]]]}}, {"type": "Feature", "properties": {"ID_BATI": 306, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014927347609272692", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563688464951952, -1.632588853600673], [13.563722824368767, -1.632721770292443], [13.56363726714028, -1.632743887127049], [13.563602907723293, -1.632610970435333], [13.563688464951952, -1.632588853600673]]]}}, {"type": "Feature", "properties": {"ID_BATI": 307, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.04199254150253255", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563989561947494, -1.632416152320903], [13.564093804235142, -1.632518140721279], [13.563930144907317, -1.632685416829993], [13.563825902619612, -1.632583428429593], [13.563989561947494, -1.632416152320903]]]}}, {"type": "Feature", "properties": {"ID_BATI": 308, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": "Paroisse Notre Dame de l'Espérance de Mingara", "USAGE_BATI": "Religieux", "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.09304563286634912", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56358629089624, -1.632951435868795], [13.56343076932501, -1.632990316261673], [13.563417206397162, -1.632955052649549], [13.563390984736941, -1.632947819087972], [13.563333116245246, -1.632920693232617], [13.56328428970545, -1.632859207960229], [13.563363697896763, -1.63276498480781], [13.563338541416329, -1.632729908049153], [13.5633973141031, -1.632673847947778], [13.563447044838199, -1.632660285020108], [13.563465128741825, -1.632660285020111], [13.563485925231134, -1.632667518581517], [13.563527518209469, -1.63267836892374], [13.56355102728412, -1.632683794094811], [13.563538041982213, -1.632733672913851], [13.563654105534965, -1.632769692637061], [13.563641446802421, -1.632809477225128], [13.5636152251422, -1.632859207960218], [13.563572727968563, -1.632912555475861], [13.563585386701163, -1.632950531673599], [13.56358629089624, -1.632951435868795]]]}}, {"type": "Feature", "properties": {"ID_BATI": 309, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.058162868970097044", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56673312807641, -1.630157115836538], [13.56678785567965, -1.630430753852245], [13.566621750997854, -1.630463974788659], [13.566567023394782, -1.630190336772951], [13.56673312807641, -1.630157115836538]]]}}, {"type": "Feature", "properties": {"ID_BATI": 310, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": "EACMG Eglise Locale Mabuku", "USAGE_BATI": "Religieux", "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.04482079085370351", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566206887683848, -1.63005298087643], [13.566238372108842, -1.630087613743845], [13.566241419982987, -1.630085501012949], [13.566257371607378, -1.630108513192226], [13.566319101861495, -1.630197566673694], [13.56610970929296, -1.630342713795074], [13.566032027414451, -1.630230648134324], [13.566206805777767, -1.630109494950655], [13.566178713662111, -1.63007859362335], [13.566206887683848, -1.63005298087643]]]}}, {"type": "Feature", "properties": {"ID_BATI": 311, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01700510554751381", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566235820726263, -1.629800196685658], [13.566361932159566, -1.629759745848616], [13.566393804494396, -1.629859112539574], [13.566267693061093, -1.629899563376736], [13.566235820726263, -1.629800196685658]]]}}, {"type": "Feature", "properties": {"ID_BATI": 312, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019951901509810705", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565945526483574, -1.630644905342761], [13.566093053065856, -1.630635387498726], [13.566100115010272, -1.630744847636485], [13.565952588427876, -1.630754365480591], [13.565945526483574, -1.630644905342761]]]}}, {"type": "Feature", "properties": {"ID_BATI": 313, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016740367991500534", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566538012273952, -1.630468825228382], [13.566659364785323, -1.630518793909466], [13.56661989248397, -1.630614655212817], [13.566498539972656, -1.630564686531609], [13.566538012273952, -1.630468825228382]]]}}, {"type": "Feature", "properties": {"ID_BATI": 314, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.027029809174733237", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566326240244564, -1.631139833232004], [13.56626707774086, -1.631082149790872], [13.566452675699168, -1.63089179291046], [13.56651183820287, -1.63094947635153], [13.566326240244564, -1.631139833232004]]]}}, {"type": "Feature", "properties": {"ID_BATI": 315, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02082967639907729", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566621293409185, -1.630840021145275], [13.56651183820287, -1.63094947635153], [13.566434505720224, -1.630872143868774], [13.566543960926595, -1.630762688662565], [13.566621293409185, -1.630840021145275]]]}}, {"type": "Feature", "properties": {"ID_BATI": 316, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008861318116611802", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566840203821698, -1.630609213427649], [13.566764061069648, -1.63066632049179], [13.566718660953654, -1.630605787003784], [13.566794803705818, -1.630548679939748], [13.566840203821698, -1.630609213427649]]]}}, {"type": "Feature", "properties": {"ID_BATI": 317, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005183038274699356", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566728369154475, -1.630506896604465], [13.56678785567965, -1.630478343072347], [13.566815480943376, -1.630535895705234], [13.566755994418315, -1.63056444923734], [13.566728369154475, -1.630506896604465]]]}}, {"type": "Feature", "properties": {"ID_BATI": 318, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.023644672524160706", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565939815777199, -1.630885706796555], [13.565969796985826, -1.631094147580649], [13.565879472965378, -1.631107139391816], [13.565849491756753, -1.630898698607717], [13.565939815777199, -1.630885706796555]]]}}, {"type": "Feature", "properties": {"ID_BATI": 319, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01786391719346866", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565688544694867, -1.631218355445188], [13.565761356201733, -1.631121273436186], [13.565857067641218, -1.631193057015759], [13.56578425613452, -1.631290139024766], [13.565688544694867, -1.631218355445188]]]}}, {"type": "Feature", "properties": {"ID_BATI": 320, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02750007105474979", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565679864004553, -1.631323942591169], [13.565714853077168, -1.63134924238205], [13.565742986395607, -1.63131074415673], [13.565788482057258, -1.631343990986179], [13.56567997863533, -1.631492469353025], [13.565634482973735, -1.631459222523457], [13.565653848781892, -1.631432721943779], [13.565653049014657, -1.631432143650611], [13.56563229002603, -1.631457421611629], [13.565607167128464, -1.631436789965505], [13.56562665555657, -1.631413059150252], [13.565619328432263, -1.631407761075642], [13.565618886818584, -1.631408372540595], [13.565577185919835, -1.631378255224831], [13.56565142510317, -1.631275462509332], [13.565693126002088, -1.63130557982515], [13.565679864004553, -1.631323942591169]]]}}, {"type": "Feature", "properties": {"ID_BATI": 321, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03150897291262518", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565964108243747, -1.631519770922574], [13.565889847096116, -1.631615249540907], [13.56582023470736, -1.631561106571946], [13.565800461602407, -1.631587317431928], [13.565754217818666, -1.631552431770448], [13.565876998006674, -1.631389676637645], [13.565896600135261, -1.631404464208232], [13.565969796985826, -1.631455349761379], [13.5659387327525, -1.631500034429335], [13.565964108243747, -1.631519770922574]]]}}, {"type": "Feature", "properties": {"ID_BATI": 322, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008499340138526167", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565454405732055, -1.631395387344007], [13.565542921681471, -1.631431079259122], [13.565515855245794, -1.631498204019186], [13.565427339296377, -1.63146251210406], [13.565454405732055, -1.631395387344007]]]}}, {"type": "Feature", "properties": {"ID_BATI": 323, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012932535323679065", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565324065578977, -1.631575081116234], [13.565308974161441, -1.631577983311965], [13.565308929707783, -1.631577752152347], [13.565261321721609, -1.631586153561672], [13.565244537271326, -1.631491041676381], [13.565290688401547, -1.631482897359325], [13.565287559012518, -1.63146662453699], [13.565338763927116, -1.631456777438024], [13.565360179076094, -1.631568136212986], [13.565324065578977, -1.631575081116234]]]}}, {"type": "Feature", "properties": {"ID_BATI": 324, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012690071621641982", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565144599909104, -1.631496752382868], [13.565167442734719, -1.63159668974515], [13.565069366114642, -1.631619107258244], [13.565046523289027, -1.631519169896029], [13.565144599909104, -1.631496752382868]]]}}, {"type": "Feature", "properties": {"ID_BATI": 325, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01229876233561845", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56512746778975, -1.631439645318716], [13.565233115858518, -1.631428223905919], [13.565234543534984, -1.631533871974511], [13.565153894759533, -1.631537417353], [13.565144599909104, -1.631496752382868], [13.565129675206038, -1.631500163743561], [13.565126040113114, -1.631441072995352], [13.56512746778975, -1.631439645318716]]]}}, {"type": "Feature", "properties": {"ID_BATI": 327, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.05131873411104898", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564209118212204, -1.632624200560592], [13.564196841969078, -1.632683253523047], [13.564110084784318, -1.632665217979311], [13.564122361027273, -1.632606165016789], [13.564108106694848, -1.632603201750554], [13.564179844046691, -1.632258120351532], [13.56428085556388, -1.632279119161521], [13.564209118212204, -1.632624200560592]]]}}, {"type": "Feature", "properties": {"ID_BATI": 328, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.017963973009184724", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "MultiPolygon", "coordinates": [[[[13.564349441538468, -1.632172072347765], [13.564353667070577, -1.632279119161587], [13.56428085556388, -1.632279119161521], [13.56426187267789, -1.632275172898461], [13.564228174376296, -1.632268167516771], [13.564223748499785, -1.63224913795289], [13.564203761027272, -1.632246282599679], [13.564203509175572, -1.632175153721156], [13.564349441538468, -1.632172072347765]]], [[[13.56434938404084, -1.632170615739718], [13.564350811717475, -1.632172043416351], [13.564349441538468, -1.632172072347765], [13.56434938404084, -1.632170615739718]]]]}}, {"type": "Feature", "properties": {"ID_BATI": 329, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.020107232924032725", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565310210394955, -1.632763101530205], [13.565334480897377, -1.632950127165259], [13.565244537271326, -1.632955837871626], [13.565223122122177, -1.632777378296162], [13.565310210394955, -1.632764529206839], [13.565310210394955, -1.632763101530205]]]}}, {"type": "Feature", "properties": {"ID_BATI": 330, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012650729890845832", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56522169444554, -1.632918718279992], [13.565144599909104, -1.632927284339581], [13.565143182252712, -1.632793082883661], [13.565225148792592, -1.632794267215054], [13.56522169444554, -1.632918718279992]]]}}, {"type": "Feature", "properties": {"ID_BATI": 331, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01635162401062262", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56472057995768, -1.632998668169707], [13.564851926205336, -1.632994385139972], [13.564855222010067, -1.633095456488203], [13.564723875762581, -1.633099739518067], [13.56472057995768, -1.632998668169707]]]}}, {"type": "Feature", "properties": {"ID_BATI": 332, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010768997689627576", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564656334510687, -1.633222813396465], [13.564683460366043, -1.633321323082105], [13.564600875323208, -1.633344063891059], [13.564573749467684, -1.633245554205415], [13.564656334510687, -1.633222813396465]]]}}, {"type": "Feature", "properties": {"ID_BATI": 333, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008251050950906938", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564416484841331, -1.633298480256536], [13.564497862407677, -1.633278492784037], [13.564516950588882, -1.633356208950542], [13.564435573022479, -1.633376196422995], [13.564416484841331, -1.633298480256536]]]}}, {"type": "Feature", "properties": {"ID_BATI": 334, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03386010953860241", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564318604245443, -1.633466712979381], [13.564212327086977, -1.633485505891604], [13.564170924465373, -1.633251366928615], [13.564277201623838, -1.633232574016397], [13.564313668448563, -1.633226125614445], [13.5643224021523, -1.63327551621449], [13.564285935327518, -1.633281964616455], [13.564318604245443, -1.633466712979381]]]}}, {"type": "Feature", "properties": {"ID_BATI": 335, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011411026025016327", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565191713236914, -1.633378430146253], [13.565210273032733, -1.633489788921341], [13.565129242738976, -1.633503293970304], [13.565110682943157, -1.633391935195214], [13.565191713236914, -1.633378430146253]]]}}, {"type": "Feature", "properties": {"ID_BATI": 336, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015256225905547035", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56492539931827, -1.633221629469522], [13.564927868088546, -1.633258308340768], [13.564943652028887, -1.633257245960172], [13.564947580537819, -1.633315612375789], [13.56479910217098, -1.633325606111954], [13.564795173662219, -1.633267239696406], [13.564827616151092, -1.633265056067336], [13.564825147381045, -1.633228377196077], [13.56492539931827, -1.633221629469522]]]}}, {"type": "Feature", "properties": {"ID_BATI": 337, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.05389215141087625", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565390205494907, -1.633460648567108], [13.565394498366572, -1.633489070337192], [13.565448087136076, -1.63348445061569], [13.565452978055418, -1.633541185278997], [13.56540302038468, -1.633545491974822], [13.565431608116342, -1.633734762474943], [13.56528593989276, -1.633756764446212], [13.565244537271326, -1.633482650538384], [13.565390205494907, -1.633460648567108]]]}}, {"type": "Feature", "properties": {"ID_BATI": 338, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01853283741432515", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564690598749054, -1.633025794025235], [13.564696309455485, -1.633174272392004], [13.564606553515205, -1.633177724543598], [13.56460600100229, -1.633163359206778], [13.564582095327182, -1.633164278655677], [13.564579339088937, -1.63309261646021], [13.564603244764044, -1.633091697011249], [13.564600842808773, -1.633029246176766], [13.564690598749054, -1.633025794025235]]]}}, {"type": "Feature", "properties": {"ID_BATI": 339, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010743916976061883", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564419340194434, -1.633498354981042], [13.56451499452686, -1.633479795185171], [13.564532064120101, -1.633567769242748], [13.564436409787618, -1.633586329038559], [13.564419340194434, -1.633498354981042]]]}}, {"type": "Feature", "properties": {"ID_BATI": 340, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008800282132384745", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56497613406981, -1.633328461465228], [13.564978989423082, -1.633426971150869], [13.564906445774113, -1.633429073865326], [13.564903590421011, -1.633330564179689], [13.56497613406981, -1.633328461465228]]]}}, {"type": "Feature", "properties": {"ID_BATI": 341, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012143335738083988", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564814806613697, -1.633391279235758], [13.564899059055506, -1.633389224298126], [13.564901914408779, -1.633506293779597], [13.5648176619668, -1.633508348717159], [13.564814806613697, -1.633391279235758]]]}}, {"type": "Feature", "properties": {"ID_BATI": 342, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0102097305817093", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564907605592852, -1.633525480836457], [13.564979348489999, -1.633517409760537], [13.564992197579443, -1.63363162388885], [13.564920454682294, -1.633639694964751], [13.564907605592852, -1.633525480836457]]]}}, {"type": "Feature", "properties": {"ID_BATI": 343, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01082787121150759", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565054656283053, -1.633508348717152], [13.565068108573202, -1.633622693183668], [13.564992197579443, -1.63363162388885], [13.564978745289295, -1.633517279422392], [13.565054656283053, -1.633508348717152]]]}}, {"type": "Feature", "properties": {"ID_BATI": 344, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004303586546939914", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56496899568674, -1.633442675593416], [13.564978989423082, -1.633501210334203], [13.564920928373795, -1.63351112319628], [13.564910934637624, -1.633452588455496], [13.56496899568674, -1.633442675593416]]]}}, {"type": "Feature", "properties": {"ID_BATI": 345, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006645978789636865", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565014681338084, -1.633662537790422], [13.565078028305209, -1.63365161589957], [13.56509230507112, -1.633734421142499], [13.565028958104165, -1.633745343033413], [13.565014681338084, -1.633662537790422]]]}}, {"type": "Feature", "properties": {"ID_BATI": 346, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014631186419236475", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564427906254082, -1.633753909092995], [13.56441385630501, -1.63365172764475], [13.564528070433084, -1.633636023202033], [13.564542120382384, -1.633738204650395], [13.564427906254082, -1.633753909092995]]]}}, {"type": "Feature", "properties": {"ID_BATI": 347, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015881383295580236", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.5647848254049, -1.633574021841009], [13.564809095907094, -1.633675386879865], [13.564686315719314, -1.633689663645834], [13.564656334510687, -1.633676814556397], [13.56464491309788, -1.633623990522101], [13.564786253081536, -1.633571166487797], [13.5647848254049, -1.633574021841009]]]}}, {"type": "Feature", "properties": {"ID_BATI": 348, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014856400624668458", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564542120382384, -1.633738204650395], [13.564528070433084, -1.633636023202033], [13.564636347038231, -1.63361114143266], [13.564667755923494, -1.633703940411925], [13.564542120382384, -1.633738204650395]]]}}, {"type": "Feature", "properties": {"ID_BATI": 349, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.028439778175600804", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564041005894524, -1.633693946675687], [13.564252302031719, -1.633659682437215], [13.564269586572095, -1.633766270435278], [13.56405829043473, -1.633800534673755], [13.564041005894524, -1.633693946675687]]]}}, {"type": "Feature", "properties": {"ID_BATI": 350, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02316994851641357", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56399532024318, -1.633419832767744], [13.564180738057248, -1.633395640231579], [13.564193767291158, -1.633495499627821], [13.564008349477037, -1.633519692164044], [13.56399532024318, -1.633419832767744]]]}}, {"type": "Feature", "properties": {"ID_BATI": 351, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02511428474797285", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563961056004814, -1.633275637430821], [13.56412095578429, -1.633254222281828], [13.564137750466898, -1.633379622578788], [13.563977850687422, -1.633401037727939], [13.563961056004814, -1.633275637430821]]]}}, {"type": "Feature", "properties": {"ID_BATI": 354, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010031667398661376", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563157274077014, -1.63371678950137], [13.563225193470316, -1.633676256960144], [13.563278017504729, -1.633764772909558], [13.563210098111256, -1.63380530545078], [13.563157274077014, -1.63371678950137]]]}}, {"type": "Feature", "properties": {"ID_BATI": 355, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01258472506213002", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563000229650527, -1.633738204650397], [13.563113016102136, -1.633673959203175], [13.563152017270115, -1.633742427920193], [13.563039230818504, -1.633806673367299], [13.563000229650527, -1.633738204650397]]]}}, {"type": "Feature", "properties": {"ID_BATI": 356, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016730313659342938", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562890298552134, -1.633815299187], [13.562970999277525, -1.633735943473535], [13.5630552321972, -1.63382160406973], [13.56297453147181, -1.633900959783154], [13.562890298552134, -1.633815299187]]]}}, {"type": "Feature", "properties": {"ID_BATI": 357, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01819870180978396", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56240060547708, -1.633432681857194], [13.562617612320878, -1.633562600428086], [13.562586203435616, -1.633611141432651], [13.56239061174091, -1.633502638010774], [13.562397750123978, -1.633432681857189], [13.56240060547708, -1.633432681857194]]]}}, {"type": "Feature", "properties": {"ID_BATI": 358, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008624855440330429", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562440580422049, -1.633613996785872], [13.562439628637605, -1.633615186516409], [13.56237419345996, -1.633597340558874], [13.562376572921039, -1.633498592927135], [13.562465310316952, -1.633544076636841], [13.562440580422049, -1.633613996785872]]]}}, {"type": "Feature", "properties": {"ID_BATI": 359, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013103775086370296", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564494895747146, -1.634802513599541], [13.564560652218347, -1.634894102970015], [13.564483923769558, -1.634949190061429], [13.564418167298527, -1.634857600690961], [13.564494895747146, -1.634802513599541]]]}}, {"type": "Feature", "properties": {"ID_BATI": 360, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008672512733517214", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564565349109273, -1.634746150910014], [13.564629246823188, -1.634706684674822], [13.564678564176631, -1.634786531818298], [13.56461466646249, -1.634825998053485], [13.564565349109273, -1.634746150910014]]]}}, {"type": "Feature", "properties": {"ID_BATI": 361, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009425100932584609", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564640499361872, -1.634912890533259], [13.564602119900997, -1.634849370589114], [13.564685995901357, -1.634793453255498], [13.564727811507794, -1.634856137638452], [13.564640499361872, -1.634912890533259]]]}}, {"type": "Feature", "properties": {"ID_BATI": 362, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014190622231690214", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56383717452002, -1.634768848836355], [13.563953768109343, -1.634810489404008], [13.563922436745033, -1.634898217224195], [13.563805843155649, -1.634856576656597], [13.56383717452002, -1.634768848836355]]]}}, {"type": "Feature", "properties": {"ID_BATI": 363, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010234307298931527", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564214319089444, -1.634796212637917], [13.564191300811501, -1.634879915467315], [13.564098915230716, -1.634854509432609], [13.564121933508831, -1.634770806603224], [13.564214319089444, -1.634796212637917]]]}}, {"type": "Feature", "properties": {"ID_BATI": 365, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.022400122213945724", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563703924703645, -1.634717690424743], [13.563819328562602, -1.634779556410929], [13.563776186319899, -1.634860033286603], [13.563737662752487, -1.634839381477204], [13.563718439415936, -1.634877828150487], [13.563617074377078, -1.634827145631045], [13.563657525214069, -1.634746243956848], [13.563682045269559, -1.634758503984592], [13.563703924703645, -1.634717690424743]]]}}, {"type": "Feature", "properties": {"ID_BATI": 17, "STATUT_OCC": "Locataire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.009390750764193944", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563981131910907, -1.63497943113543], [13.564004811540372, -1.634899781472931], [13.564092851597536, -1.634925955543966], [13.564069171968072, -1.635005605206461], [13.563981131910907, -1.63497943113543]]]}}, {"type": "Feature", "properties": {"ID_BATI": 367, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.012292268183644046", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56414650445072, -1.635015123050498], [13.564277374806181, -1.63500798466743], [13.56428152631463, -1.635084095656842], [13.564150655959395, -1.635091234039971], [13.56414650445072, -1.635015123050498]]]}}, {"type": "Feature", "properties": {"ID_BATI": 368, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003709623243327951", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564421332197071, -1.634988948979465], [13.564480818722132, -1.634965154369352], [13.564498295452951, -1.635008846196397], [13.56443880892789, -1.635032640806518], [13.564421332197071, -1.634988948979465]]]}}, {"type": "Feature", "properties": {"ID_BATI": 369, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007945617831667187", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563869297243684, -1.635172167476806], [13.563784221599917, -1.635156286690012], [13.563797913413453, -1.635082937689164], [13.56388298905722, -1.635098818475902], [13.563869297243684, -1.635172167476806]]]}}, {"type": "Feature", "properties": {"ID_BATI": 370, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02331490442964714", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563268483339812, -1.634963964638816], [13.563373179623966, -1.635057953348626], [13.563283209880865, -1.635158172809263], [13.56317851359671, -1.635064184099462], [13.563268483339812, -1.634963964638816]]]}}, {"type": "Feature", "properties": {"ID_BATI": 371, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019324884879263118", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563111438913268, -1.634812868864975], [13.56319947897049, -1.634679619048662], [13.563281528912967, -1.634733830617733], [13.563193488855745, -1.634867080434113], [13.563111438913268, -1.634812868864975]]]}}, {"type": "Feature", "properties": {"ID_BATI": 372, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009508496848063078", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563322021212457, -1.634904478113702], [13.563285333556848, -1.634832849833692], [13.563370800162888, -1.634789074254966], [13.563407487818667, -1.63486070253493], [13.563322021212457, -1.634904478113702]]]}}, {"type": "Feature", "properties": {"ID_BATI": 373, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003096577690014965", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564390399203832, -1.63491875487978], [13.564433551078082, -1.634912461898063], [13.564441879191747, -1.63496956896222], [13.564398727317496, -1.63497586194393], [13.564390399203832, -1.63491875487978]]]}}, {"type": "Feature", "properties": {"ID_BATI": 374, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00425300539159798", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564112002266143, -1.63498656951839], [13.564136986606798, -1.634913995957725], [13.56417956821065, -1.634928655198387], [13.564154583869993, -1.635001228759056], [13.564112002266143, -1.63498656951839]]]}}, {"type": "Feature", "properties": {"ID_BATI": 375, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014185046336362847", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56390379942826, -1.634415498877039], [13.563957337300906, -1.634435724295543], [13.56395036365649, -1.63445418394253], [13.563991839485482, -1.634470226480113], [13.563969283421955, -1.634528542156495], [13.56388969009322, -1.634497756057553], [13.563876618687402, -1.634534422258747], [13.563830036136949, -1.63451781570024], [13.56384354967355, -1.63447990929149], [13.563843171988651, -1.634479763205827], [13.563848659006966, -1.634465577256089], [13.563865728052178, -1.634421447529569], [13.563896984864245, -1.634433537428608], [13.56390379942826, -1.634415498877039]]]}}, {"type": "Feature", "properties": {"ID_BATI": 376, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01745788994988543", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564637863148448, -1.633586256716508], [13.564614745748713, -1.633499226505821], [13.564767031253098, -1.63345877566865], [13.564790148652834, -1.633545805879346], [13.564637863148448, -1.633586256716508]]]}}, {"type": "Feature", "properties": {"ID_BATI": 377, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0076944304760574594", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564465352225568, -1.633192455919976], [13.56454378593776, -1.633193626572445], [13.564542596207275, -1.633273338516177], [13.564464162495142, -1.633272167863711], [13.564465352225568, -1.633192455919976]]]}}, {"type": "Feature", "properties": {"ID_BATI": 379, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0233887838820694", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562915133380386, -1.633004478500591], [13.563104068257928, -1.633065719460893], [13.563074557267782, -1.633156764004976], [13.562885622390299, -1.633095523044574], [13.562915133380386, -1.633004478500591]]]}}, {"type": "Feature", "properties": {"ID_BATI": 380, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004347057701775339", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562869923621236, -1.633153194813471], [13.562896137732992, -1.633111416073005], [13.562956813988706, -1.633149487449092], [13.562930599876893, -1.633191266189551], [13.562869923621236, -1.633153194813471]]]}}, {"type": "Feature", "properties": {"ID_BATI": 381, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004092786822107155", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563003173437608, -1.633174609962516], [13.563036291559172, -1.633211214202051], [13.562986322878034, -1.633256423961202], [13.562953204756468, -1.633219819721538], [13.563003173437608, -1.633174609962516]]]}}, {"type": "Feature", "properties": {"ID_BATI": 382, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0038942392801865934", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562616511024203, -1.633382812800508], [13.56265222617236, -1.633342768543407], [13.562696246201085, -1.633382029649973], [13.56266053105287, -1.633422073907131], [13.562616511024203, -1.633382812800508]]]}}, {"type": "Feature", "properties": {"ID_BATI": 383, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0037925137165235353", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562671833492573, -1.633276926785759], [13.562708803772239, -1.63331025210829], [13.562667341267684, -1.633356249574268], [13.562630370988074, -1.633322924251787], [13.562671833492573, -1.633276926785759]]]}}, {"type": "Feature", "properties": {"ID_BATI": 384, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011216978156546247", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562717043251723, -1.633314998161774], [13.562744048708964, -1.633342174324977], [13.56275227629203, -1.633333524814533], [13.562787832216657, -1.633367346303938], [13.562695033237446, -1.633464904205201], [13.562659477312708, -1.633431082715847], [13.562699932482417, -1.633388552922042], [13.562671657307988, -1.63336009901559], [13.562717043251723, -1.633314998161774]]]}}, {"type": "Feature", "properties": {"ID_BATI": 385, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.019844763757797774", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562014772186787, -1.63360166402037], [13.561982471784631, -1.633663609997028], [13.561934662702583, -1.633638680975644], [13.561926700544007, -1.633653950868739], [13.561913258654613, -1.633679729834745], [13.561854324384, -1.633648999822239], [13.561867766273394, -1.633623220856183], [13.561829699779594, -1.633603371898739], [13.56183766193817, -1.633588102005606], [13.561826202496604, -1.633582126725404], [13.561858502898758, -1.633520180748689], [13.562014772186787, -1.63360166402037]]]}}, {"type": "Feature", "properties": {"ID_BATI": 443, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01657280671756962", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56174852539538, -1.627419930125836], [13.561835114462438, -1.627465798928915], [13.561838858854527, -1.627473755762117], [13.56182809372727, -1.627477032105194], [13.561829029825294, -1.627484988938383], [13.561827625678259, -1.627512603830034], [13.561844007393649, -1.627521964810253], [13.561860857158049, -1.627530389692462], [13.561850092030795, -1.627557536535097], [13.561836050560462, -1.627562685074227], [13.56182434933518, -1.627572046054449], [13.561807499570783, -1.627575790446538], [13.561767247355826, -1.627557068486084], [13.561715293915592, -1.62752664530036], [13.561726059042847, -1.627483116742339], [13.561730271483949, -1.627458310144745], [13.56174852539538, -1.627419930125836]]]}}, {"type": "Feature", "properties": {"ID_BATI": 45, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.02427720091743977", "ID_PROPRIE": 3, "ID_PARCELL": null, "NOM": "Mr Loumbangoye", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562120888508389, -1.630890417613791], [13.5620190376153, -1.63092018941324], [13.561973827856207, -1.630765524447789], [13.562102318750362, -1.630717935227716], [13.56212582633276, -1.63078140569962], [13.562092618623979, -1.630793704851045], [13.562120888508389, -1.630890417613791]]]}}, {"type": "Feature", "properties": {"ID_BATI": 46, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.01116858634250093", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": "OFOULOU JOSETTE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562044685700243, -1.634369906932534], [13.562143671278022, -1.634375617638904], [13.562138398399497, -1.634467014200878], [13.562039412821548, -1.63446130349439], [13.562044685700243, -1.634369906932534]]]}}, {"type": "Feature", "properties": {"ID_BATI": 18, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.007122482382383896", "ID_PROPRIE": 1, "ID_PARCELL": null, "NOM": "LAURA", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562020891090185, -1.63426996957032], [13.562106551686327, -1.634293764180309], [13.56208912503206, -1.634356500135593], [13.562003464435975, -1.634332705525482], [13.562020891090185, -1.63426996957032]]]}}, {"type": "Feature", "properties": {"ID_BATI": 19, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.015248149229492991", "ID_PROPRIE": 6, "ID_PARCELL": null, "NOM": "ETOUGHE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56191461066311, -1.633322039032185], [13.561998091572718, -1.633265123126479], [13.562067703854552, -1.633365674200265], [13.561984634115733, -1.633423184019473], [13.56191461066311, -1.633322039032185]]]}}, {"type": "Feature", "properties": {"ID_BATI": 20, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.011971309815812856", "ID_PROPRIE": 6, "ID_PARCELL": null, "NOM": "ETOUGHE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561986551710845, -1.633449831978973], [13.562097760204153, -1.63337769674002], [13.562137703470057, -1.633439275941784], [13.562026494976806, -1.633511411180669], [13.561986551710845, -1.633449831978973]]]}}, {"type": "Feature", "properties": {"ID_BATI": 21, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.008575548632076243", "ID_PROPRIE": 7, "ID_PARCELL": null, "NOM": "PAKAMOYE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562357747627743, -1.633000489553188], [13.562450922311314, -1.63302002618047], [13.562435898630383, -1.633091677581719], [13.562342723946756, -1.633072140954543], [13.562357747627743, -1.633000489553188]]]}}, {"type": "Feature", "properties": {"ID_BATI": 47, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.01676207013174426", "ID_PROPRIE": 5, "ID_PARCELL": null, "NOM": "TSIBA KOYE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56282963231564, -1.631816269381038], [13.562927046534071, -1.631795473087208], [13.562955600066005, -1.631929223842754], [13.562858185847631, -1.631950020136522], [13.56282963231564, -1.631816269381038]]]}}, {"type": "Feature", "properties": {"ID_BATI": 22, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.008237733179173664", "ID_PROPRIE": 4, "ID_PARCELL": null, "NOM": "MOUEMBE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56163570290397, -1.629134499838357], [13.561680917481283, -1.629152920592108], [13.561688447996687, -1.629136899565536], [13.56173925024217, -1.62916077862764], [13.561725065661506, -1.629190956049964], [13.56171113181773, -1.629225157302752], [13.561614763647071, -1.629185896196189], [13.56163570290397, -1.629134499838357]]]}}, {"type": "Feature", "properties": {"ID_BATI": 23, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.048850596170892824", "ID_PROPRIE": 4, "ID_PARCELL": null, "NOM": "MOUEMBE", "PRENOM": null}, "geometry": {"type": "MultiPolygon", "coordinates": [[[[13.562174936357053, -1.629284548649427], [13.562244892510648, -1.629394479747875], [13.562163197467555, -1.62944646750242], [13.56217179546843, -1.629459296265737], [13.562109950591832, -1.62950074549161], [13.562020006965783, -1.629366543890845], [13.562081851842379, -1.629325094665031], [13.562090632779416, -1.62933819638067], [13.562174936357053, -1.629284548649427]]], [[[13.561802027228227, -1.628948188041699], [13.561773260902214, -1.629060225311663], [13.561768279076432, -1.629079628212086], [13.561688803203594, -1.629059222244684], [13.561693785029378, -1.629039819344265], [13.561667612833446, -1.62903309945613], [13.56165249956689, -1.629029219022813], [13.561661979906944, -1.628992295592984], [13.561677093173671, -1.628996176026303], [13.56169637915963, -1.628921062186175], [13.561802027228227, -1.628948188041699]]]]}}, {"type": "Feature", "properties": {"ID_BATI": 24, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.011827043515630067", "ID_PROPRIE": 4, "ID_PARCELL": null, "NOM": "MOUEMBE", "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56156646058861, -1.62910237711486], [13.561596198844768, -1.629031996575351], [13.561712083602174, -1.629080961965832], [13.561682345346071, -1.629151342505334], [13.56156646058861, -1.62910237711486]]]}}, {"type": "Feature", "properties": {"ID_BATI": 48, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.015828724137645623", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563436716939293, -1.629361048320739], [13.563499748921402, -1.629420703589465], [13.563461915491361, -1.629460678534433], [13.56345035027357, -1.629472898387123], [13.563458845926675, -1.62948168699382], [13.563424982683955, -1.629514421461579], [13.563418537228415, -1.629520652068555], [13.563350321593873, -1.629450084170804], [13.563356172601006, -1.629444428197366], [13.563341657835055, -1.629430367018071], [13.563384606743341, -1.629386032661379], [13.563399456242395, -1.629400418113681], [13.563436716939293, -1.629361048320739]]]}}, {"type": "Feature", "properties": {"ID_BATI": 25, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.024320791112854203", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563212077719356, -1.629232552991881], [13.563144281181735, -1.629366996973324], [13.56310037077185, -1.629344854117053], [13.5631020142348, -1.629341595046533], [13.563024118400849, -1.629289664490613], [13.563105020075, -1.629168311979363], [13.563168167309472, -1.629210410135605], [13.563212077719356, -1.629232552991881]]]}}, {"type": "Feature", "properties": {"ID_BATI": 386, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.008234591129573528", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561749614817813, -1.63343170918307], [13.561846026139449, -1.633514509494491], [13.561811716181012, -1.633554459446372], [13.561715304859206, -1.633471659134833], [13.561749614817813, -1.63343170918307]]]}}, {"type": "Feature", "properties": {"ID_BATI": 387, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00709954151273123", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56214696502036, -1.63388631784153], [13.562168628076222, -1.633823836405832], [13.562251065980035, -1.633852418606125], [13.562229402924117, -1.633914900041766], [13.56214696502036, -1.63388631784153]]]}}, {"type": "Feature", "properties": {"ID_BATI": 388, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006994548261899035", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562672547330807, -1.633545032554542], [13.562733368675595, -1.63359368963034], [13.56268777588133, -1.63365068062325], [13.562626954536597, -1.633602023547374], [13.562672547330807, -1.633545032554542]]]}}, {"type": "Feature", "properties": {"ID_BATI": 49, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.011628169047887786", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565021629364423, -1.634379647850998], [13.565013063304718, -1.634470305315285], [13.564926077152961, -1.634462086151361], [13.56490418298256, -1.634460017410782], [13.564910574495855, -1.634392373895147], [13.564932468666427, -1.634394442635601], [13.56493464321261, -1.634371428687068], [13.565021629364423, -1.634379647850998]]]}}, {"type": "Feature", "properties": {"ID_BATI": 26, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.011977807293037768", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561881930567496, -1.634247126744647], [13.561890496626972, -1.634341353400425], [13.561788031575077, -1.634350668405199], [13.561779465515372, -1.634256441749298], [13.561881930567496, -1.634247126744647]]]}}, {"type": "Feature", "properties": {"ID_BATI": 27, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.011499718867012416", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561648731497314, -1.634210683910913], [13.5618118180696, -1.634172342103117], [13.561824585557135, -1.634226648508273], [13.56166149898479, -1.634264990316121], [13.561648731497314, -1.634210683910913]]]}}, {"type": "Feature", "properties": {"ID_BATI": 28, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.009850006130285329", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561685387088232, -1.634263530153925], [13.561773280835611, -1.63425000803898], [13.561786969228592, -1.634338982594213], [13.561699075481386, -1.634352504709234], [13.561685387088232, -1.634263530153925]]]}}, {"type": "Feature", "properties": {"ID_BATI": 29, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "Precaire", "SUPERFICIE": "0.010061248549426091", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561642556790162, -1.634106485727504], [13.561652038043462, -1.634266481877149], [13.561601108876403, -1.634269499901897], [13.561591627623102, -1.634109503752255], [13.561642556790162, -1.634106485727504]]]}}, {"type": "Feature", "properties": {"ID_BATI": 50, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.022293430347385585", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563085890246782, -1.633421260444375], [13.563096675444967, -1.633438948169276], [13.563110788819984, -1.633427034281275], [13.563214381141165, -1.633549751338769], [13.563136658533608, -1.633615361332041], [13.563033066212428, -1.633492644274606], [13.563043663919814, -1.633483698157985], [13.563027355505994, -1.633456952359488], [13.563085890246782, -1.633421260444375]]]}}, {"type": "Feature", "properties": {"ID_BATI": 51, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.011009761014289689", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563168695489823, -1.633305618639556], [13.563218664170904, -1.633388423882487], [13.563139449741414, -1.633436225693457], [13.56308948106033, -1.633353420450414], [13.563168695489823, -1.633305618639556]]]}}, {"type": "Feature", "properties": {"ID_BATI": 52, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": "0.019107189327094237", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56327248757907, -1.63398037429419], [13.563138048032272, -1.634062465698896], [13.5630866718314, -1.633978327862742], [13.563221111378141, -1.633896236458045], [13.56327248757907, -1.63398037429419]]]}}, {"type": "Feature", "properties": {"ID_BATI": 442, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02782301160894858", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56142128842032, -1.6278283761219], [13.56154835163801, -1.62794972863322], [13.561473069174212, -1.628028553801135], [13.561459776964, -1.628042471527121], [13.561427277102382, -1.628011432333318], [13.561440569312538, -1.627997514607326], [13.561387306116389, -1.627946645262689], [13.56137227526267, -1.627962383450773], [13.561330975102749, -1.627922939477849], [13.561346005956468, -1.627907201289809], [13.561357302550732, -1.627895373091118], [13.561341338530553, -1.627878344802987], [13.561387024181727, -1.627835514504906], [13.561400620218933, -1.627850016944414], [13.56142128842032, -1.6278283761219]]]}}, {"type": "Feature", "properties": {"ID_BATI": 440, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.017276556466725015", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563403533417784, -1.629091388108062], [13.5633698064957, -1.629191035831919], [13.563252261122102, -1.629151251243854], [13.56325927837446, -1.629130518452942], [13.563256591741151, -1.629099426583199], [13.563258971202231, -1.629076821703556], [13.56327324796814, -1.629049457902111], [13.563285988043958, -1.629051603520002], [13.563403533417784, -1.629091388108062]]]}}, {"type": "Feature", "properties": {"ID_BATI": 437, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010227855809475295", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562826864626857, -1.630316520156042], [13.562757606212699, -1.630263042140196], [13.562815665061294, -1.630187851172417], [13.562884923475394, -1.63024132918821], [13.562826864626857, -1.630316520156042]]]}}, {"type": "Feature", "properties": {"ID_BATI": 439, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007664479466201738", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56246380382089, -1.630495075674965], [13.562530859677736, -1.630541141275047], [13.562487504201215, -1.630604252112725], [13.56242044834454, -1.63055818651259], [13.56246380382089, -1.630495075674965]]]}}, {"type": "Feature", "properties": {"ID_BATI": 67, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02027235506444122", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562149907970593, -1.630984434860416], [13.562297434552988, -1.630948742945287], [13.562322960105348, -1.631054248562073], [13.562175433523123, -1.631089940477182], [13.562149907970593, -1.630984434860416]]]}}, {"type": "Feature", "properties": {"ID_BATI": 389, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006956401349976659", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56276391863355, -1.633545984338978], [13.562842916738816, -1.633594525343424], [13.562810994251038, -1.633646477627505], [13.562731996145772, -1.63359793662307], [13.56276391863355, -1.633545984338978]]]}}, {"type": "Feature", "properties": {"ID_BATI": 390, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.003470957773554255", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563019115826307, -1.632240671517714], [13.563057874249637, -1.632235245338451], [13.563067867985808, -1.632306629168565], [13.563029109562649, -1.632312055347819], [13.563019115826307, -1.632240671517714]]]}}, {"type": "Feature", "properties": {"ID_BATI": 391, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.03302345898979256", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563165601649075, -1.632222359070221], [13.56321439976341, -1.632447661001542], [13.563238978023207, -1.632440546242207], [13.563254682465924, -1.632494797953137], [13.563226383416634, -1.632502989783182], [13.563232702449568, -1.632532164893182], [13.563154745103759, -1.63254904966408], [13.563087644303266, -1.632239243841129], [13.563165601649075, -1.632222359070221]]]}}, {"type": "Feature", "properties": {"ID_BATI": 392, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006533127170917578", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562796398276134, -1.632831729631503], [13.562842083927478, -1.632770339537622], [13.562897747413217, -1.632811763527011], [13.562852061762044, -1.632873153621011], [13.562796398276134, -1.632831729631503]]]}}, {"type": "Feature", "properties": {"ID_BATI": 393, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006541876316213165", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562860643723354, -1.63290454113832], [13.562833735469212, -1.632939521868702], [13.56280696520605, -1.63291892935859], [13.562791149309021, -1.632939490024732], [13.5627549956547, -1.632911679521321], [13.562770811551786, -1.632891118855291], [13.562759496285878, -1.632882414804663], [13.562786404540022, -1.632847434074164], [13.562860643723354, -1.63290454113832]]]}}, {"type": "Feature", "properties": {"ID_BATI": 394, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.021825332903840047", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563739506852075, -1.631245018773258], [13.563861204280215, -1.631176697410123], [13.56387634706647, -1.631203670497719], [13.563876384838922, -1.631203649345202], [13.563896194281142, -1.631239023349112], [13.563912217139773, -1.63126763559671], [13.5637570630621, -1.63135132226069], [13.563728033637915, -1.63131515445337], [13.563713756871836, -1.631286600921393], [13.563746593433734, -1.631270896478662], [13.56373564791295, -1.631250433114127], [13.563739506852075, -1.631245018773258]]]}}, {"type": "Feature", "properties": {"ID_BATI": 395, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00801037213987438", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563466048896771, -1.63139511223749], [13.56343347003309, -1.631333057259096], [13.563515713027188, -1.631289879687189], [13.563548291890868, -1.63135193466559], [13.563466048896771, -1.63139511223749]]]}}, {"type": "Feature", "properties": {"ID_BATI": 396, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.014947176093084272", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563361189079274, -1.631366327189645], [13.56341201360658, -1.631460034911876], [13.563311843282804, -1.631514364579002], [13.563261018755497, -1.631420656856798], [13.563361189079274, -1.631366327189645]]]}}, {"type": "Feature", "properties": {"ID_BATI": 399, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00696681436279905", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.5632995068338, -1.631724084213998], [13.563403819622067, -1.631692790377489], [13.563418759175136, -1.631742588887612], [13.563314446386698, -1.631773882724188], [13.5632995068338, -1.631724084213998]]]}}, {"type": "Feature", "properties": {"ID_BATI": 400, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.017830622393713566", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56371894610362, -1.63159455149827], [13.563869536551806, -1.631572333235457], [13.563883432091984, -1.631666514118138], [13.5637328416438, -1.631688732381015], [13.56371894610362, -1.63159455149827]]]}}, {"type": "Feature", "properties": {"ID_BATI": 401, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0035797495250750218", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56378535861927, -1.631680983974725], [13.56385295113381, -1.631671011308633], [13.5638591664067, -1.631713137048513], [13.563791573892388, -1.631723109714581], [13.56378535861927, -1.631680983974725]]]}}, {"type": "Feature", "properties": {"ID_BATI": 402, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00954482198447222", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563926609663724, -1.631662401968348], [13.56402324518183, -1.63163772907017], [13.56404248647732, -1.631713090810813], [13.563945850959215, -1.63173776370905], [13.563926609663724, -1.631662401968348]]]}}, {"type": "Feature", "properties": {"ID_BATI": 403, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007240539488103241", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563630534885023, -1.631409504761555], [13.563692049667395, -1.631380366180396], [13.563729059014804, -1.63145849702477], [13.56366754423243, -1.631487635605931], [13.563630534885023, -1.631409504761555]]]}}, {"type": "Feature", "properties": {"ID_BATI": 404, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02234578960879444", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565509787300357, -1.633074925392296], [13.565637558774654, -1.633069370110721], [13.565643726999156, -1.633211239275565], [13.565515955524859, -1.633216794557143], [13.565509787300357, -1.633074925392296]]]}}, {"type": "Feature", "properties": {"ID_BATI": 405, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.018293797868734692", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565612591042964, -1.632795299212316], [13.565738011609142, -1.632813803885995], [13.565720894055914, -1.63292982285776], [13.565595473489907, -1.632911318184086], [13.565612591042964, -1.632795299212316]]]}}, {"type": "Feature", "properties": {"ID_BATI": 406, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.011682648423977662", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565713338710736, -1.632694551544497], [13.565830534977522, -1.632727448742166], [13.565809454490648, -1.632802547976038], [13.56569225822409, -1.63276965077836], [13.565713338710736, -1.632694551544497]]]}}, {"type": "Feature", "properties": {"ID_BATI": 407, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013530041900969809", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565693903992951, -1.632453695025504], [13.565745171783306, -1.632482055930779], [13.565760628432429, -1.632460159011311], [13.565805473648481, -1.632491814457918], [13.565775660228155, -1.632534050136714], [13.565748291983198, -1.632583523502434], [13.56565165646532, -1.63253006555629], [13.565693903992951, -1.632453695025504]]]}}, {"type": "Feature", "properties": {"ID_BATI": 408, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01809726888166042", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565801749929562, -1.633366888021381], [13.565783712781752, -1.633238824273344], [13.565896329372663, -1.633222962781647], [13.565914366520246, -1.63335102652962], [13.565801749929562, -1.633366888021381]]]}}, {"type": "Feature", "properties": {"ID_BATI": 409, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.01258771056130645", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.566108105082549, -1.633192121658857], [13.566225301349107, -1.633163336610892], [13.56624552190533, -1.633245663161004], [13.566128325638772, -1.633274448208967], [13.566108105082549, -1.633192121658857]]]}}, {"type": "Feature", "properties": {"ID_BATI": 410, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.015547383789074956", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565929226570347, -1.633218850631912], [13.566087544334039, -1.633200345958296], [13.566096747407187, -1.633279083361862], [13.565938429643495, -1.633297588035529], [13.565929226570347, -1.633218850631912]]]}}, {"type": "Feature", "properties": {"ID_BATI": 411, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02062448998790278", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56574747439987, -1.633268374384321], [13.565696890112008, -1.633274364652952], [13.565684154477255, -1.633166819722583], [13.565734738765116, -1.633160829454035], [13.565728656877582, -1.633109471498992], [13.565812030303789, -1.633099598290533], [13.565827782612757, -1.633232617254808], [13.56574440918655, -1.633242490463372], [13.56574747439987, -1.633268374384321]]]}}, {"type": "Feature", "properties": {"ID_BATI": 412, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.02648109049257473", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.565165549108826, -1.632386497700914], [13.565161158612113, -1.632529188840358], [13.565061242630861, -1.632526114502475], [13.565060678469194, -1.632533157622279], [13.565009157095176, -1.63252903070355], [13.565021133667074, -1.632379512503342], [13.565072655041092, -1.632383639421958], [13.565165549108826, -1.632386497700914]]]}}, {"type": "Feature", "properties": {"ID_BATI": 413, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007231720926909475", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563201066102351, -1.632159973013191], [13.563277208854515, -1.632133323049918], [13.56330127691706, -1.63220208894302], [13.563225134164897, -1.632228738906351], [13.563201066102351, -1.632159973013191]]]}}, {"type": "Feature", "properties": {"ID_BATI": 415, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.030394914812918068", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561522879959057, -1.63158109718779], [13.561531724339545, -1.631604092576997], [13.561571825873727, -1.631588219053021], [13.561610920016221, -1.631686983202591], [13.561609529339307, -1.631687533678863], [13.561616868668807, -1.631703639429648], [13.561522879959057, -1.631746469727709], [13.561513368494332, -1.631725597346755], [13.561427534554753, -1.631759573281152], [13.561388440412259, -1.631660809131571], [13.56147009001171, -1.631628489498503], [13.561461013972917, -1.631604891797912], [13.561522879959057, -1.63158109718779]]]}}, {"type": "Feature", "properties": {"ID_BATI": 416, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.013462647189595736", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561562141065565, -1.631948723913178], [13.561503665467512, -1.631868984461282], [13.56159289525533, -1.63180354928363], [13.561651370853383, -1.63188328873559], [13.561562141065565, -1.631948723913178]]]}}, {"type": "Feature", "properties": {"ID_BATI": 417, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.006835822798922891", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561651370853383, -1.631763125954763], [13.561744169832593, -1.631728623770189], [13.56176372522242, -1.631781221025621], [13.561670926243266, -1.631815723210195], [13.561651370853383, -1.631763125954763]]]}}, {"type": "Feature", "properties": {"ID_BATI": 418, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.00935836141061461", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562075095711066, -1.631871082934937], [13.562044883383692, -1.631881500979032], [13.562044826312729, -1.631881335473105], [13.562013918362597, -1.631891804295032], [13.561988064585648, -1.631815474096871], [13.562018554392466, -1.63180514690435], [13.562009191468519, -1.631777994425307], [13.562052310032868, -1.631763125954763], [13.56208800194787, -1.631866632508487], [13.562075095711066, -1.631871082934937]]]}}, {"type": "Feature", "properties": {"ID_BATI": 419, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.016396909748057804", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561986874855222, -1.631921360111682], [13.561897645067575, -1.631973708253844], [13.56188931695408, -1.631949913643715], [13.56185906531556, -1.631967198609003], [13.561831020159332, -1.63193682660819], [13.561802466627341, -1.631938016338725], [13.561792948783252, -1.631915411459151], [13.561817933123677, -1.631893996310116], [13.561817933123677, -1.631877340083063], [13.561845296925412, -1.631860683856076], [13.561865522343908, -1.631878529813608], [13.561897645067575, -1.63186425304753], [13.56191311156391, -1.631877340083065], [13.561945234287634, -1.631863063316984], [13.561989254316302, -1.631923739572646], [13.561986874855222, -1.631921360111682]]]}}, {"type": "Feature", "properties": {"ID_BATI": 420, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010534010430324451", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561353938227683, -1.631835699515365], [13.561369850444805, -1.631859293492537], [13.561403111922857, -1.631836481708429], [13.561436029632262, -1.631884478466014], [13.56140239359769, -1.63190754713298], [13.56140248498184, -1.631907682633651], [13.561385121550643, -1.631919392854624], [13.561351326570104, -1.631942184818226], [13.561336461034443, -1.631920142816969], [13.561318246312624, -1.631933257416683], [13.561296831163531, -1.631903514154149], [13.561315958484045, -1.631889742483341], [13.561302779816117, -1.631870201699941], [13.561353938227683, -1.631835699515365]]]}}, {"type": "Feature", "properties": {"ID_BATI": 421, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009201480712006015", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561517453132069, -1.63176393549815], [13.561555002682725, -1.631815474096861], [13.561471721547491, -1.631876150352523], [13.561453027663163, -1.631850492079877], [13.561434171996837, -1.631824611753701], [13.561437043445153, -1.631822519698457], [13.56142328923437, -1.631798449829713], [13.561453875589905, -1.63178097191229], [13.561465690608202, -1.631801648194135], [13.561517453132069, -1.63176393549815]]]}}, {"type": "Feature", "properties": {"ID_BATI": 422, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0036504141576820985", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562256943679415, -1.632651854640409], [13.562342604275557, -1.632661372484445], [13.562338802941554, -1.632695584490931], [13.562253142345412, -1.632686066646891], [13.562256943679415, -1.632651854640409]]]}}, {"type": "Feature", "properties": {"ID_BATI": 424, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010972024779836647", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.562890594145188, -1.632836976706761], [13.562934380388128, -1.632879034545113], [13.562957813918617, -1.632847684281214], [13.563010444698705, -1.63288702446033], [13.562968051500604, -1.632943739684777], [13.562922415376022, -1.632909627834065], [13.562900016157357, -1.632932947568572], [13.562847168981818, -1.632882186465797], [13.562890594145188, -1.632836976706761]]]}}, {"type": "Feature", "properties": {"ID_BATI": 425, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.007168854643846862", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563754926384208, -1.634005800171621], [13.56384203888615, -1.634043548922475], [13.56381763815017, -1.6340998583134], [13.563730525648225, -1.634062109562527], [13.563754926384208, -1.634005800171621]]]}}, {"type": "Feature", "properties": {"ID_BATI": 426, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.009562797581288033", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563270000123111, -1.633883842668755], [13.563370179500453, -1.633822863917375], [13.563404635999461, -1.633879471023024], [13.56330445662229, -1.633940449774397], [13.563270000123111, -1.633883842668755]]]}}, {"type": "Feature", "properties": {"ID_BATI": 428, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.004323645564023173", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563926296157888, -1.634921909072943], [13.563981680199788, -1.634937095019843], [13.563965499864992, -1.634996105652755], [13.563910115823148, -1.634980919705871], [13.563926296157888, -1.634921909072943]]]}}, {"type": "Feature", "properties": {"ID_BATI": 429, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.005523121795308544", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.564003390694495, -1.634821019926213], [13.56399052563063, -1.634845034712213], [13.564022426382564, -1.634857187733472], [13.564006262556918, -1.634899616540164], [13.563932036118558, -1.63487133897826], [13.563948199944036, -1.634828910171675], [13.563962040799822, -1.634834183032129], [13.563976740731222, -1.634806743160248], [13.564003390694495, -1.634821019926213]]]}}, {"type": "Feature", "properties": {"ID_BATI": 434, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.010153458241320005", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.563460036927722, -1.629471506425602], [13.563475503424058, -1.629455445063795], [13.563498108303634, -1.629431650453747], [13.563542723197656, -1.629477455078018], [13.563552835906876, -1.62946912696452], [13.563574251055854, -1.629495301035609], [13.563571276729647, -1.629501249688125], [13.563588527821935, -1.629522664837165], [13.563559379424646, -1.629542295390421], [13.56353677454507, -1.629563710539563], [13.563514764530794, -1.629530398085429], [13.563506436417128, -1.629523259702469], [13.563498604024801, -1.629527721191772], [13.563479568336732, -1.629511659830028], [13.56346499413803, -1.629493813872446], [13.563460532648719, -1.62947834737599], [13.563460036927722, -1.629471506425602]]]}}, {"type": "Feature", "properties": {"ID_BATI": 53, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Moyen", "TYPE_BATI": "En dur", "SUPERFICIE": "0.016912763353652552", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56263038827592, -1.634386816528891], [13.562544727679608, -1.634343748284722], [13.562606593665691, -1.634226202911013], [13.562693443992488, -1.634272602400706], [13.562689874800924, -1.634285689436241], [13.562711289950075, -1.634296397010705], [13.562694633723083, -1.63432614027335], [13.562670839112911, -1.634314242968226], [13.56263038827592, -1.634386816528891]]]}}, {"type": "Feature", "properties": {"ID_BATI": 436, "STATUT_OCC": null, "TYPE_DOCUM": null, "NOM_BATI": null, "USAGE_BATI": null, "ETAT_BATI": null, "TYPE_BATI": null, "SUPERFICIE": "0.0010323911643994506", "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.56479800398506, -1.63479786974688], [13.564817434058057, -1.634778026268005], [13.564840171377682, -1.634799936775896], [13.56482363514516, -1.634818126631552], [13.56479800398506, -1.63479786974688]]]}}, {"type": "Feature", "properties": {"ID_BATI": 54, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Plan de bornage", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "Bon", "TYPE_BATI": "En dur", "SUPERFICIE": null, "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": null}, "geometry": {"type": "Polygon", "coordinates": [[[13.561885791965718, -1.630120431661507], [13.561823942420276, -1.630039648581747], [13.561923659034354, -1.629968963386957], [13.562015802234706, -1.630077515650385], [13.561974148459205, -1.630106547069673], [13.561940068097432, -1.630078777886006], [13.561940068097432, -1.630078777886006], [13.561885791965718, -1.630120431661507]]]}}, {"type": "Feature", "properties": {"ID_BATI": 30, "STATUT_OCC": "Proprietaire", "TYPE_DOCUM": "Aucun", "NOM_BATI": null, "USAGE_BATI": "Habitat", "ETAT_BATI": "A_renover", "TYPE_BATI": "Precaire", "SUPERFICIE": null, "ID_PROPRIE": null, "ID_PARCELL": null, "NOM": null, "PRENOM": "NADEGE"}, "geometry": {"type": "Polygon", "coordinates": [[[13.562646920045328, -1.633491863005863], [13.562664591344026, -1.633472929471544], [13.562696147234556, -1.633499436419591], [13.56267973817148, -1.633519632189531], [13.56267973817148, -1.633519632189531], [13.562646920045328, -1.633491863005863]]]}}]};
        
        // Initialisation de la carte
        function initMap() {
            // Créer la carte
            map = L.map('map').setView([14.7167, -17.4677], 13);
            
            // Ajouter le fond de carte par défaut
            currentBasemap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            // Ajouter les données URBATIMS
            addUrbatimsLayer();
            
            // Calculer les statistiques
            updateStatistics();
            
            // Gestionnaire de clic pour les mesures
            map.on('click', function(e) {
                if (measureTool) {
                    addMeasurePoint(e.latlng);
                }
            });
            
            console.log('Carte initialisée avec', urbatimsGeoJsonData.features.length, 'entités URBATIMS');
        }
        
        // Ajouter la couche URBATIMS
        function addUrbatimsLayer() {
            if (urbatimsLayer) {
                map.removeLayer(urbatimsLayer);
            }
            
            urbatimsLayer = L.geoJSON(urbatimsGeoJsonData, {
                style: function(feature) {
                    return getFeatureStyle(feature);
                },
                onEachFeature: function(feature, layer) {
                    const props = feature.properties;
                    const popupContent = `
                        <div style="font-family: Arial, sans-serif;">
                            <h4 style="margin: 0 0 10px 0; color: #333;">Parcelle #${props.OBJECTID || 'N/A'}</h4>
                            <p><strong>Propriétaire:</strong> ${props.NOM || 'Non renseigné'}</p>
                            <p><strong>Type document:</strong> ${props.TYPE_DOCUM || 'Non défini'}</p>
                            <p><strong>Usage bâti:</strong> ${props.USAGE_BATI || 'Non renseigné'}</p>
                            <p><strong>Type bâti:</strong> ${props.TYPE_BATI || 'Non renseigné'}</p>
                            <p><strong>État bâti:</strong> ${props.ETAT_BATI || 'Non renseigné'}</p>
                            <p><strong>Superficie:</strong> ${props.SUPERFICIE || 'Non renseignée'}</p>
                            <div style="margin-top: 10px;">
                                <button onclick="editEntity(${props.OBJECTID})" style="background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">
                                    <i class="fas fa-edit"></i> Éditer
                                </button>
                                <button onclick="deleteEntity(${props.OBJECTID})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-left: 5px;">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    `;
                    layer.bindPopup(popupContent);
                }
            }).addTo(map);
            
            // Ajuster la vue sur les données
            if (urbatimsGeoJsonData.features.length > 0) {
                map.fitBounds(urbatimsLayer.getBounds());
            }
        }
        
        // Style des entités
        function getFeatureStyle(feature) {
            const typeDoc = feature.properties.TYPE_DOCUM;
            let color = '#87CEEB'; // Bleu clair par défaut
            
            if (typeDoc === 'Aucun') {
                color = '#90EE90'; // Vert clair
            } else if (typeDoc === 'Plan de bornage') {
                color = '#FFB6C1'; // Rose clair
            }
            
            return {
                fillColor: color,
                weight: 1,
                opacity: 1,
                color: '#333',
                fillOpacity: 0.7
            };
        }
        
        // Centrer la carte
        function centerMap() {
            if (urbatimsLayer && urbatimsGeoJsonData.features.length > 0) {
                map.fitBounds(urbatimsLayer.getBounds());
            }
        }
        
        // Activer l'outil de mesure
        function activateMeasureTool() {
            measureTool = !measureTool;
            const btn = document.getElementById('measureBtn');
            
            if (measureTool) {
                btn.classList.add('active');
                document.getElementById('measurementInfo').style.display = 'block';
                map.getContainer().style.cursor = 'crosshair';
            } else {
                btn.classList.remove('active');
                document.getElementById('measurementInfo').style.display = 'none';
                map.getContainer().style.cursor = '';
            }
        }
        
        // Ajouter un point de mesure
        function addMeasurePoint(latlng) {
            const marker = L.marker(latlng, {
                icon: L.divIcon({
                    className: 'measure-marker',
                    html: '<div style="background: red; width: 8px; height: 8px; border-radius: 50%; border: 2px solid white;"></div>',
                    iconSize: [12, 12],
                    iconAnchor: [6, 6]
                })
            }).addTo(map);
            
            measureMarkers.push({marker: marker, latlng: latlng});
            
            if (measureMarkers.length > 1) {
                const lastPoint = measureMarkers[measureMarkers.length - 2].latlng;
                const currentPoint = latlng;
                
                // Calculer la distance
                const distance = lastPoint.distanceTo(currentPoint);
                totalDistance += distance;
                
                // Dessiner la ligne
                const line = L.polyline([lastPoint, currentPoint], {
                    color: 'red',
                    weight: 3,
                    opacity: 0.7
                }).addTo(map);
                
                measureMarkers[measureMarkers.length - 1].line = line;
                
                // Mettre à jour l'affichage
                updateMeasurementDisplay();
            }
        }
        
        // Mettre à jour l'affichage des mesures
        function updateMeasurementDisplay() {
            const resultsDiv = document.getElementById('measurementResults');
            resultsDiv.innerHTML = `
                <p><strong>Distance totale:</strong> ${(totalDistance / 1000).toFixed(3)} km</p>
                <p><strong>Points:</strong> ${measureMarkers.length}</p>
                <button onclick="clearMeasurements()" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-top: 5px;">
                    <i class="fas fa-eraser"></i> Effacer
                </button>
            `;
        }
        
        // Effacer les mesures
        function clearMeasurements() {
            measureMarkers.forEach(item => {
                map.removeLayer(item.marker);
                if (item.line) {
                    map.removeLayer(item.line);
                }
            });
            measureMarkers = [];
            totalDistance = 0;
            document.getElementById('measurementResults').innerHTML = '<p>Cliquez sur la carte pour commencer à mesurer</p>';
        }
        
        // Changer le fond de carte
        function changeBasemap() {
            const basemapType = document.getElementById('basemapSelect').value;
            
            if (currentBasemap) {
                map.removeLayer(currentBasemap);
            }
            
            switch(basemapType) {
                case 'satellite':
                    currentBasemap = L.tileLayer('https://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', {
                        maxZoom: 20,
                        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                        attribution: '© Google'
                    });
                    break;
                case 'terrain':
                    currentBasemap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenTopoMap contributors'
                    });
                    break;
                case 'cartodb':
                    currentBasemap = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
                        attribution: '© CartoDB'
                    });
                    break;
                default:
                    currentBasemap = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '© OpenStreetMap contributors'
                    });
            }
            
            currentBasemap.addTo(map);
        }
        
        // Basculer la couche URBATIMS
        function toggleUrbatimsLayer() {
            const checkbox = document.getElementById('urbatimsLayer');
            if (checkbox.checked) {
                if (!map.hasLayer(urbatimsLayer)) {
                    map.addLayer(urbatimsLayer);
                }
            } else {
                if (map.hasLayer(urbatimsLayer)) {
                    map.removeLayer(urbatimsLayer);
                }
            }
        }
        
        // Appliquer les filtres
        function applyFilters() {
            const documentFilter = document.getElementById('documentFilter').value;
            const usageFilter = document.getElementById('usageFilter').value;
            
            filteredData = urbatimsGeoJsonData.features.filter(feature => {
                const props = feature.properties;
                
                if (documentFilter && props.TYPE_DOCUM !== documentFilter) {
                    return false;
                }
                
                if (usageFilter && props.USAGE_BATI !== usageFilter) {
                    return false;
                }
                
                return true;
            });
            
            // Recréer la couche avec les données filtrées
            if (urbatimsLayer) {
                map.removeLayer(urbatimsLayer);
            }
            
            urbatimsLayer = L.geoJSON({
                type: "FeatureCollection",
                features: filteredData
            }, {
                style: function(feature) {
                    return getFeatureStyle(feature);
                },
                onEachFeature: function(feature, layer) {
                    const props = feature.properties;
                    const popupContent = `
                        <div style="font-family: Arial, sans-serif;">
                            <h4 style="margin: 0 0 10px 0; color: #333;">Parcelle #${props.OBJECTID || 'N/A'}</h4>
                            <p><strong>Propriétaire:</strong> ${props.NOM || 'Non renseigné'}</p>
                            <p><strong>Type document:</strong> ${props.TYPE_DOCUM || 'Non défini'}</p>
                            <p><strong>Usage bâti:</strong> ${props.USAGE_BATI || 'Non renseigné'}</p>
                            <p><strong>Type bâti:</strong> ${props.TYPE_BATI || 'Non renseigné'}</p>
                            <p><strong>État bâti:</strong> ${props.ETAT_BATI || 'Non renseigné'}</p>
                            <p><strong>Superficie:</strong> ${props.SUPERFICIE || 'Non renseignée'}</p>
                            <div style="margin-top: 10px;">
                                <button onclick="editEntity(${props.OBJECTID})" style="background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">
                                    <i class="fas fa-edit"></i> Éditer
                                </button>
                                <button onclick="deleteEntity(${props.OBJECTID})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-left: 5px;">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    `;
                    layer.bindPopup(popupContent);
                }
            }).addTo(map);
            
            if (filteredData.length > 0) {
                map.fitBounds(urbatimsLayer.getBounds());
            }
            
            console.log('Filtres appliqués:', filteredData.length, 'entités affichées');
        }
        
        // Réinitialiser les filtres
        function resetFilters() {
            document.getElementById('documentFilter').value = '';
            document.getElementById('usageFilter').value = '';
            addUrbatimsLayer();
        }
        
        // Calculer les statistiques
        function updateStatistics() {
            const features = urbatimsGeoJsonData.features;
            
            const totalParcels = features.length;
            const owners = new Set(features.map(f => f.properties.NOM).filter(n => n)).size;
            const habitat = features.filter(f => f.properties.USAGE_BATI === 'Habitat').length;
            const documents = features.filter(f => f.properties.TYPE_DOCUM && f.properties.TYPE_DOCUM !== 'Aucun').length;
            
            document.getElementById('totalParcels').textContent = totalParcels;
            document.getElementById('totalOwners').textContent = owners;
            document.getElementById('totalHabitat').textContent = habitat;
            document.getElementById('totalDocuments').textContent = documents;
        }
        
        // Basculer les sections
        function toggleSection(sectionId) {
            const section = document.getElementById(sectionId);
            const isActive = section.classList.contains('active');
            
            // Fermer toutes les sections
            document.querySelectorAll('.section-content').forEach(s => {
                s.classList.remove('active');
            });
            
            // Ouvrir la section cliquée si elle n'était pas active
            if (!isActive) {
                section.classList.add('active');
            }
        }
        
        // Modals
        function showComplaintModal() {
            document.getElementById('complaintModal').style.display = 'flex';
        }
        
        function closeComplaintModal() {
            document.getElementById('complaintModal').style.display = 'none';
        }
        
        function showAuthModal() {
            document.getElementById('authModal').style.display = 'flex';
        }
        
        function closeAuthModal() {
            document.getElementById('authModal').style.display = 'none';
        }
        
        function submitComplaint() {
            const email = document.getElementById('complaintEmail').value;
            const subject = document.getElementById('complaintSubject').value;
            const message = document.getElementById('complaintMessage').value;
            
            if (!email || !subject || !message) {
                alert('Veuillez remplir tous les champs');
                return;
            }
            
            // Simuler l'envoi
            alert('Réclamation envoyée avec succès !');
            closeComplaintModal();
            
            // Réinitialiser le formulaire
            document.getElementById('complaintEmail').value = '';
            document.getElementById('complaintSubject').value = '';
            document.getElementById('complaintMessage').value = '';
        }
        
        function login() {
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (email === 'admin@mingara.com' && password === 'admin123') {
                alert('Connexion réussie !');
                closeAuthModal();
            } else {
                alert('Identifiants incorrects');
            }
        }
        
        // Table attributaire
        function showAttributeTable() {
            const modal = document.getElementById('attributeTableModal');
            const content = document.getElementById('attributeTableContent');
            
            let html = `
                <div style="max-height: 400px; overflow-y: auto;">
                    <table class="table" id="dataTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Propriétaire</th>
                                <th>Type Document</th>
                                <th>Usage Bâti</th>
                                <th>Type Bâti</th>
                                <th>État Bâti</th>
                                <th>Superficie</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            urbatimsGeoJsonData.features.forEach(feature => {
                const props = feature.properties;
                html += `
                    <tr>
                        <td>${props.OBJECTID || ''}</td>
                        <td>${props.NOM || ''}</td>
                        <td>${props.TYPE_DOCUM || ''}</td>
                        <td>${props.USAGE_BATI || ''}</td>
                        <td>${props.TYPE_BATI || ''}</td>
                        <td>${props.ETAT_BATI || ''}</td>
                        <td>${props.SUPERFICIE || ''}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="editEntity(${props.OBJECTID})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteEntity(${props.OBJECTID})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            content.innerHTML = html;
            modal.style.display = 'flex';
        }
        
        function closeAttributeTable() {
            document.getElementById('attributeTableModal').style.display = 'none';
        }
        
        function filterTable() {
            const input = document.getElementById('tableSearch');
            const filter = input.value.toLowerCase();
            const table = document.getElementById('dataTable');
            const rows = table.getElementsByTagName('tr');
            
            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < cells.length - 1; j++) {
                    if (cells[j].textContent.toLowerCase().includes(filter)) {
                        found = true;
                        break;
                    }
                }
                
                rows[i].style.display = found ? '' : 'none';
            }
        }
        
        // Gestion des entités
        function addNewEntity() {
            document.getElementById('addEntityModal').style.display = 'flex';
        }
        
        function closeAddEntityModal() {
            document.getElementById('addEntityModal').style.display = 'none';
        }
        
        function saveNewEntity() {
            const name = document.getElementById('newEntityName').value;
            const document = document.getElementById('newEntityDocument').value;
            const usage = document.getElementById('newEntityUsage').value;
            const type = document.getElementById('newEntityType').value;
            const state = document.getElementById('newEntityState').value;
            const area = document.getElementById('newEntityArea').value;
            
            if (!name || !type) {
                alert('Veuillez remplir au moins le nom et le type de bâti');
                return;
            }
            
            // Générer un nouvel ID
            const newId = Math.max(...urbatimsGeoJsonData.features.map(f => f.properties.OBJECTID || 0)) + 1;
            
            // Créer une nouvelle entité (position par défaut au centre de la carte)
            const center = map.getCenter();
            const newFeature = {
                type: "Feature",
                properties: {
                    OBJECTID: newId,
                    NOM: name,
                    TYPE_DOCUM: document,
                    USAGE_BATI: usage,
                    TYPE_BATI: type,
                    ETAT_BATI: state,
                    SUPERFICIE: area
                },
                geometry: {
                    type: "Point",
                    coordinates: [center.lng, center.lat]
                }
            };
            
            // Ajouter à la collection
            urbatimsGeoJsonData.features.push(newFeature);
            
            // Recharger la couche
            addUrbatimsLayer();
            updateStatistics();
            
            // Fermer le modal
            closeAddEntityModal();
            
            // Réinitialiser le formulaire
            document.getElementById('newEntityName').value = '';
            document.getElementById('newEntityType').value = '';
            document.getElementById('newEntityArea').value = '';
            
            alert('Nouvelle entité ajoutée avec succès !');
        }
        
        function editEntity(id) {
            const feature = urbatimsGeoJsonData.features.find(f => f.properties.OBJECTID === id);
            if (!feature) return;
            
            const props = feature.properties;
            const newName = prompt('Nom du propriétaire:', props.NOM || '');
            if (newName !== null) {
                props.NOM = newName;
                addUrbatimsLayer(); // Recharger la couche
                alert('Entité modifiée avec succès !');
            }
        }
        
        function deleteEntity(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette entité ?')) {
                const index = urbatimsGeoJsonData.features.findIndex(f => f.properties.OBJECTID === id);
                if (index !== -1) {
                    urbatimsGeoJsonData.features.splice(index, 1);
                    addUrbatimsLayer();
                    updateStatistics();
                    alert('Entité supprimée avec succès !');
                }
            }
        }
        
        function exportToCSV() {
            const features = urbatimsGeoJsonData.features;
            let csv = 'ID,Propriétaire,Type Document,Usage Bâti,Type Bâti,État Bâti,Superficie\n';
            
            features.forEach(feature => {
                const props = feature.properties;
                csv += `${props.OBJECTID || ''},`;
                csv += `"${props.NOM || ''}",`;
                csv += `"${props.TYPE_DOCUM || ''}",`;
                csv += `"${props.USAGE_BATI || ''}",`;
                csv += `"${props.TYPE_BATI || ''}",`;
                csv += `"${props.ETAT_BATI || ''}",`;
                csv += `${props.SUPERFICIE || ''}\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'urbatims_data.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }
        
        // Fonctions pour les cartes
        function viewMap(mapPath) {
            const modal = document.getElementById('mapViewerModal');
            const image = document.getElementById('mapViewerImage');
            const title = document.getElementById('mapViewerTitle');
            
            if (mapPath.includes('carte.png')) {
                title.textContent = 'Carte de la situation foncière des ménages';
            } else if (mapPath.includes('Carte_ZE1.jpg')) {
                title.textContent = 'Situation géographique de la zone d\'étude (ZE1)';
            }
            
            image.src = 'upload/' + mapPath;
            modal.style.display = 'flex';
        }
        
        function closeMapViewer() {
            document.getElementById('mapViewerModal').style.display = 'none';
        }
        
        function downloadMap(mapPath, filename) {
            const link = document.createElement('a');
            link.href = 'upload/' + mapPath;
            link.download = filename;
            link.click();
        }
        
        // Fonctions pour les documents
        function viewDocument(documentPath) {
            const modal = document.getElementById('documentViewerModal');
            const iframe = document.getElementById('documentViewerIframe');
            const title = document.getElementById('documentViewerTitle');
            
            title.textContent = 'PROCÉDURE DE RÉGULARISATION FONCIÈRE';
            iframe.src = 'upload/' + documentPath;
            modal.style.display = 'flex';
        }
        
        function closeDocumentViewer() {
            const modal = document.getElementById('documentViewerModal');
            const iframe = document.getElementById('documentViewerIframe');
            modal.style.display = 'none';
            iframe.src = '';
        }
        
        function downloadDocument(documentPath, filename) {
            const link = document.createElement('a');
            link.href = 'upload/' + documentPath;
            link.download = filename;
            link.click();
        }

        
        function consultImage(imagePath) {
            const modal = document.createElement('div');
            modal.className = 'modal fade show';
            modal.style.display = 'block';
            modal.style.backgroundColor = 'rgba(0,0,0,0.8)';
            modal.innerHTML = `
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Consultation du document</h5>
                            <button type="button" class="btn-close" onclick="this.closest('.modal').remove()"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="${imagePath}" class="img-fluid" style="max-width: 100%; height: auto;" alt="Avis d'affichage">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="this.closest('.modal').remove()">Fermer</button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }
        
        function exportMap() {
            alert('Fonctionnalité de capture d\'écran en cours de développement');
        }
        
        // Recherche
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            if (searchTerm.length < 2) return;
            
            const matchingFeatures = urbatimsGeoJsonData.features.filter(feature => {
                const props = feature.properties;
                return Object.values(props).some(value => 
                    value && value.toString().toLowerCase().includes(searchTerm)
                );
            });
            
            if (matchingFeatures.length > 0) {
                if (urbatimsLayer) {
                    map.removeLayer(urbatimsLayer);
                }
                
                urbatimsLayer = L.geoJSON({
                    type: "FeatureCollection",
                    features: matchingFeatures
                }, {
                    style: function(feature) {
                        return getFeatureStyle(feature);
                    },
                    onEachFeature: function(feature, layer) {
                        const props = feature.properties;
                        const popupContent = `
                            <div style="font-family: Arial, sans-serif;">
                                <h4 style="margin: 0 0 10px 0; color: #333;">Parcelle #${props.OBJECTID || 'N/A'}</h4>
                                <p><strong>Propriétaire:</strong> ${props.NOM || 'Non renseigné'}</p>
                                <p><strong>Type document:</strong> ${props.TYPE_DOCUM || 'Non défini'}</p>
                                <p><strong>Usage bâti:</strong> ${props.USAGE_BATI || 'Non renseigné'}</p>
                                <p><strong>Type bâti:</strong> ${props.TYPE_BATI || 'Non renseigné'}</p>
                                <p><strong>État bâti:</strong> ${props.ETAT_BATI || 'Non renseigné'}</p>
                                <p><strong>Superficie:</strong> ${props.SUPERFICIE || 'Non renseignée'}</p>
                                <div style="margin-top: 10px;">
                                    <button onclick="editEntity(${props.OBJECTID})" style="background: #007bff; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer;">
                                        <i class="fas fa-edit"></i> Éditer
                                    </button>
                                    <button onclick="deleteEntity(${props.OBJECTID})" style="background: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; margin-left: 5px;">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </div>
                            </div>
                        `;
                        layer.bindPopup(popupContent);
                    }
                }).addTo(map);
                
                map.fitBounds(urbatimsLayer.getBounds());
            }
        });
        
        // Fermer les modals en cliquant à l'extérieur
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                e.target.style.display = 'none';
            }
        });
        
        // Initialisation au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            initMap();
        });
    
        // Fonctions d'importation
        function importDocument() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert('Document "' + file.name + '" importé avec succès!');
                    addDocumentToList(file);
                }
            };
            input.click();
        }
        
        function importMap() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.jpg,.jpeg,.png,.pdf,.tiff';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert('Carte "' + file.name + '" importée avec succès!');
                }
            };
            input.click();
        }
        
        function addDocumentToList(file) {
            const documentsContent = document.getElementById('documentsContent');
            const newDoc = document.createElement('div');
            newDoc.className = 'document-card';
            newDoc.innerHTML = '<div class="document-icon"><i class="fas fa-file" style="color: #007bff; font-size: 2rem;"></i></div><div class="document-info"><h4>' + file.name + '</h4><p>Document importé</p><div class="document-meta"><span class="document-type">' + file.type + '</span><span class="document-date">' + new Date().toLocaleDateString() + '</span></div></div><div class="document-actions"><button class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Consulter</button><button class="btn btn-success btn-sm"><i class="fas fa-download"></i> Télécharger</button></div>';
            documentsContent.appendChild(newDoc);
        }
        
        // Fonctions de cartes thématiques
        function previewThematicMap() {
            const title = document.getElementById('mapTitle').value || 'Carte thématique';
            const theme = document.getElementById('mapTheme').value;
            const format = document.getElementById('mapFormat').value;
            
            const modal = document.createElement('div');
            modal.className = 'modal fade show';
            modal.style.display = 'block';
            modal.style.backgroundColor = 'rgba(0,0,0,0.8)';
            modal.innerHTML = '<div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Aperçu - ' + title + '</h5><button type="button" class="btn-close" onclick="this.closest(\'.modal\').remove()"></button></div><div class="modal-body"><div style="background: white; padding: 20px; border: 1px solid #ddd;"><h3 style="text-align: center; margin-bottom: 20px;">' + title + '</h3><div style="height: 400px; background: #f8f9fa; border: 2px dashed #dee2e6; display: flex; align-items: center; justify-content: center;"><div style="text-align: center;"><i class="fas fa-map" style="font-size: 3rem; color: #6c757d; margin-bottom: 10px;"></i><p style="color: #6c757d;">Aperçu de la carte thématique</p><p style="color: #6c757d;">Thème: ' + getThemeLabel(theme) + '</p><p style="color: #6c757d;">Format: ' + format + '</p></div></div></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="this.closest(\'.modal\').remove()">Fermer</button><button type="button" class="btn btn-success" onclick="exportThematicMap(); this.closest(\'.modal\').remove();">Exporter</button></div></div></div>';
            document.body.appendChild(modal);
        }
        
        function exportThematicMap() {
            const title = document.getElementById('mapTitle').value || 'Carte thématique';
            const format = document.getElementById('mapFormat').value;
            const theme = document.getElementById('mapTheme').value;
            
            alert('Carte thématique "' + title + '" exportée en ' + format + '!');
        }
        
        function getThemeLabel(theme) {
            const themes = {
                'type_document': 'Type de document',
                'usage_bati': 'Usage du bâti',
                'etat_bati': 'État du bâti',
                'proprietaire': 'Propriétaire'
            };
            return themes[theme] || theme;
        }
    
        // Variables globales pour l'édition géométrique
        let editingMode = null;
        let drawingLayer = null;
        let currentBounds = [];
        let expectedBornes = 0;
        
        // Améliorer la fonction d'ajout d'entité
        function addNewEntity() {
            const modal = document.createElement('div');
            modal.className = 'modal fade show';
            modal.style.display = 'block';
            modal.style.backgroundColor = 'rgba(0,0,0,0.8)';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Ajouter une nouvelle entité</h5>
                            <button type="button" class="btn-close" onclick="this.closest('.modal').remove()"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Propriétaire</label>
                                    <input type="text" class="form-control" id="newProprietaire" placeholder="Nom du propriétaire">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Type de document</label>
                                    <select class="form-select" id="newTypeDocument">
                                        <option value="Aucun">Aucun document</option>
                                        <option value="Plan de bornage">Plan de bornage</option>
                                        <option value="Titre foncier">Titre foncier</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Usage du bâti</label>
                                    <select class="form-select" id="newUsageBati">
                                        <option value="Habitat">Habitat</option>
                                        <option value="Commercial">Commercial</option>
                                        <option value="Religieux">Religieux</option>
                                        <option value="Administratif">Administratif</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">État du bâti</label>
                                    <select class="form-select" id="newEtatBati">
                                        <option value="Bon">Bon</option>
                                        <option value="Moyen">Moyen</option>
                                        <option value="Dégradé">Dégradé</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="geometry-section">
                                <h6><i class="fas fa-map-marked-alt"></i> Définition de la géométrie</h6>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nombre de bornes</label>
                                        <input type="number" class="form-control" id="nombreBornes" min="3" max="20" value="4" placeholder="Nombre de bornes (3-20)">
                                        <small class="form-text text-muted">Minimum 3 bornes pour former un polygone</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Mode de saisie</label>
                                        <div class="btn-group w-100" role="group">
                                            <input type="radio" class="btn-check" name="saisieMode" id="modeDessin" value="dessin" checked>
                                            <label class="btn btn-outline-primary" for="modeDessin">
                                                <i class="fas fa-pencil-alt"></i> Dessiner
                                            </label>
                                            <input type="radio" class="btn-check" name="saisieMode" id="modeCoordonnees" value="coordonnees">
                                            <label class="btn btn-outline-success" for="modeCoordonnees">
                                                <i class="fas fa-map-pin"></i> Coordonnées
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div id="dessinSection" class="geometry-input-section">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Mode Dessin :</strong> Cliquez sur "Commencer le dessin" puis tracez les limites de la parcelle directement sur la carte.
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="startDrawing()">
                                        <i class="fas fa-pencil-alt"></i> Commencer le dessin sur la carte
                                    </button>
                                    <div id="drawingStatus" class="mt-2"></div>
                                </div>
                                
                                <div id="coordonneesSection" class="geometry-input-section" style="display: none;">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Mode Coordonnées :</strong> Saisissez les coordonnées X,Y de chaque borne dans l'ordre.
                                    </div>
                                    <div id="coordonneesInputs">
                                        <!-- Les champs de coordonnées seront générés dynamiquement -->
                                    </div>
                                    <button type="button" class="btn btn-success" onclick="generateCoordinateInputs()">
                                        <i class="fas fa-plus"></i> Générer les champs de coordonnées
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" onclick="cancelEntityCreation()">Annuler</button>
                            <button type="button" class="btn btn-primary" onclick="saveNewEntity()" id="saveEntityBtn" disabled>
                                <i class="fas fa-save"></i> Sauvegarder
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            
            // Ajouter les événements
            document.getElementById('nombreBornes').addEventListener('change', updateGeometryInputs);
            document.querySelectorAll('input[name="saisieMode"]').forEach(radio => {
                radio.addEventListener('change', toggleSaisieMode);
            });
        }
        
        function updateGeometryInputs() {
            const nombreBornes = parseInt(document.getElementById('nombreBornes').value);
            expectedBornes = nombreBornes;
            
            if (document.getElementById('modeCoordonnees').checked) {
                generateCoordinateInputs();
            }
        }
        
        function toggleSaisieMode() {
            const modeDessin = document.getElementById('modeDessin').checked;
            const dessinSection = document.getElementById('dessinSection');
            const coordonneesSection = document.getElementById('coordonneesSection');
            
            if (modeDessin) {
                dessinSection.style.display = 'block';
                coordonneesSection.style.display = 'none';
            } else {
                dessinSection.style.display = 'none';
                coordonneesSection.style.display = 'block';
                generateCoordinateInputs();
            }
        }
        
        function generateCoordinateInputs() {
            const nombreBornes = parseInt(document.getElementById('nombreBornes').value) || 4;
            const container = document.getElementById('coordonneesInputs');
            
            let html = '<div class="row">';
            for (let i = 1; i <= nombreBornes; i++) {
                html += `
                    <div class="col-md-6 mb-2">
                        <label class="form-label">Borne ${i}</label>
                        <div class="input-group">
                            <span class="input-group-text">X</span>
                            <input type="number" class="form-control coordinate-input" 
                                   id="x${i}" placeholder="Longitude" step="0.000001">
                            <span class="input-group-text">Y</span>
                            <input type="number" class="form-control coordinate-input" 
                                   id="y${i}" placeholder="Latitude" step="0.000001">
                        </div>
                    </div>
                `;
            }
            html += '</div>';
            
            container.innerHTML = html;
            
            // Ajouter les événements de validation
            document.querySelectorAll('.coordinate-input').forEach(input => {
                input.addEventListener('input', validateCoordinates);
            });
        }
        
        function validateCoordinates() {
            const inputs = document.querySelectorAll('.coordinate-input');
            let allFilled = true;
            
            inputs.forEach(input => {
                if (!input.value || isNaN(parseFloat(input.value))) {
                    allFilled = false;
                }
            });
            
            document.getElementById('saveEntityBtn').disabled = !allFilled;
        }
        
        function startDrawing() {
            if (!map) {
                alert('Carte non disponible');
                return;
            }
            
            editingMode = 'drawing';
            const status = document.getElementById('drawingStatus');
            status.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-mouse-pointer"></i>
                    Cliquez sur la carte pour placer les ${expectedBornes} bornes de la parcelle.
                    <br><strong>Bornes placées : 0/${expectedBornes}</strong>
                </div>
            `;
            
            // Initialiser le layer de dessin
            if (drawingLayer) {
                map.removeLayer(drawingLayer);
            }
            drawingLayer = L.layerGroup().addTo(map);
            currentBounds = [];
            
            // Ajouter l'événement de clic sur la carte
            map.on('click', onMapClick);
            
            // Changer le curseur
            document.getElementById('map').style.cursor = 'crosshair';
        }
        
        function onMapClick(e) {
            if (editingMode !== 'drawing') return;
            
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            
            // Ajouter la borne
            currentBounds.push([lat, lng]);
            
            // Ajouter un marqueur
            const marker = L.circleMarker([lat, lng], {
                radius: 6,
                fillColor: '#ff0000',
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillOpacity: 0.8
            }).addTo(drawingLayer);
            
            marker.bindPopup(`Borne ${currentBounds.length}`);
            
            // Mettre à jour le statut
            const status = document.getElementById('drawingStatus');
            status.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-mouse-pointer"></i>
                    Cliquez sur la carte pour placer les bornes de la parcelle.
                    <br><strong>Bornes placées : ${currentBounds.length}/${expectedBornes}</strong>
                </div>
            `;
            
            // Si on a toutes les bornes, dessiner le polygone
            if (currentBounds.length === expectedBornes) {
                finishDrawing();
            }
        }
        
        function finishDrawing() {
            if (currentBounds.length < 3) {
                alert('Il faut au moins 3 bornes pour former un polygone');
                return;
            }
            
            // Dessiner le polygone
            const polygon = L.polygon(currentBounds, {
                color: '#0066cc',
                weight: 2,
                opacity: 1,
                fillColor: '#0066cc',
                fillOpacity: 0.2
            }).addTo(drawingLayer);
            
            // Arrêter le mode dessin
            map.off('click', onMapClick);
            document.getElementById('map').style.cursor = '';
            editingMode = null;
            
            // Mettre à jour le statut
            const status = document.getElementById('drawingStatus');
            status.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    Polygone créé avec ${currentBounds.length} bornes.
                    <button class="btn btn-sm btn-warning ms-2" onclick="redrawPolygon()">
                        <i class="fas fa-redo"></i> Redessiner
                    </button>
                </div>
            `;
            
            // Activer le bouton de sauvegarde
            document.getElementById('saveEntityBtn').disabled = false;
        }
        
        function redrawPolygon() {
            if (drawingLayer) {
                drawingLayer.clearLayers();
            }
            currentBounds = [];
            startDrawing();
        }
        
        function saveNewEntity() {
            const proprietaire = document.getElementById('newProprietaire').value;
            const typeDocument = document.getElementById('newTypeDocument').value;
            const usageBati = document.getElementById('newUsageBati').value;
            const etatBati = document.getElementById('newEtatBati').value;
            
            let geometry = null;
            
            if (document.getElementById('modeDessin').checked) {
                if (currentBounds.length < 3) {
                    alert('Veuillez dessiner la parcelle sur la carte');
                    return;
                }
                geometry = currentBounds;
            } else {
                // Mode coordonnées
                const nombreBornes = parseInt(document.getElementById('nombreBornes').value);
                geometry = [];
                
                for (let i = 1; i <= nombreBornes; i++) {
                    const x = parseFloat(document.getElementById(`x${i}`).value);
                    const y = parseFloat(document.getElementById(`y${i}`).value);
                    
                    if (isNaN(x) || isNaN(y)) {
                        alert(`Veuillez saisir des coordonnées valides pour la borne ${i}`);
                        return;
                    }
                    
                    geometry.push([y, x]); // Leaflet utilise [lat, lng]
                }
            }
            
            // Créer la nouvelle entité
            const newEntity = {
                id: Date.now(),
                proprietaire: proprietaire,
                type_document: typeDocument,
                usage_bati: usageBati,
                etat_bati: etatBati,
                geometry: geometry,
                created: new Date().toISOString()
            };
            
            // Ajouter à la carte
            addEntityToMap(newEntity);
            
            // Ajouter à la table
            addEntityToTable(newEntity);
            
            // Fermer le modal
            document.querySelector('.modal').remove();
            
            // Nettoyer
            if (drawingLayer) {
                map.removeLayer(drawingLayer);
                drawingLayer = null;
            }
            
            alert('Nouvelle entité créée avec succès!');
        }
        
        function addEntityToMap(entity) {
            if (!entity.geometry || entity.geometry.length < 3) return;
            
            // Déterminer la couleur selon le type de document
            let color = '#28a745'; // Vert pour "Aucun"
            if (entity.type_document === 'Plan de bornage') color = '#ffc107'; // Jaune
            if (entity.type_document === 'Titre foncier') color = '#dc3545'; // Rouge
            
            // Créer le polygone
            const polygon = L.polygon(entity.geometry, {
                color: color,
                weight: 2,
                opacity: 1,
                fillColor: color,
                fillOpacity: 0.3
            });
            
            // Ajouter le popup
            polygon.bindPopup(`
                <strong>Propriétaire:</strong> ${entity.proprietaire}<br>
                <strong>Type de document:</strong> ${entity.type_document}<br>
                <strong>Usage:</strong> ${entity.usage_bati}<br>
                <strong>État:</strong> ${entity.etat_bati}
            `);
            
            // Ajouter à la couche URBATIMS
            if (window.urbatimsLayer) {
                polygon.addTo(window.urbatimsLayer);
            }
        }
        
        function addEntityToTable(entity) {
            // Simuler l'ajout à la table (dans une vraie application, cela serait sauvegardé en base)
            console.log('Nouvelle entité ajoutée:', entity);
        }
        
        function cancelEntityCreation() {
            if (drawingLayer) {
                map.removeLayer(drawingLayer);
                drawingLayer = null;
            }
            
            if (editingMode === 'drawing') {
                map.off('click', onMapClick);
                document.getElementById('map').style.cursor = '';
            }
            
            editingMode = null;
            currentBounds = [];
            
            document.querySelector('.modal').remove();
        }
    
        
        // Fonction pour visualiser un document
        function viewDocument(filePath, title) {
            console.log('Ouverture du document:', filePath, title);
            
            // Créer le modal de visualisation
            const modal = document.createElement('div');
            modal.className = 'modal document-modal';
            modal.style.display = 'block';
            
            const isImage = filePath.toLowerCase().includes('.jpg') || filePath.toLowerCase().includes('.jpeg') || filePath.toLowerCase().includes('.png');
            
            let content = '';
            if (isImage) {
                content = `<img src="${filePath}" alt="${title}" style="max-width: 100%; max-height: 80vh; object-fit: contain;">`;
            } else {
                content = `<iframe src="${filePath}" style="width: 100%; height: 80vh; border: none;"></iframe>`;
            }
            
            modal.innerHTML = `
                <div class="modal-content document-modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-${isImage ? 'image' : 'file-pdf'}"></i>
                            ${title}
                        </h5>
                        <button type="button" class="btn-close" onclick="closeDocumentModal()">&times;</button>
                    </div>
                    <div class="modal-body text-center">
                        ${content}
                    </div>
                    <div class="modal-footer">
                        <a href="${filePath}" download class="btn btn-success">
                            <i class="fas fa-download"></i> Télécharger
                        </a>
                        <button type="button" class="btn btn-secondary" onclick="closeDocumentModal()">
                            Fermer
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
        }
        
        function closeDocumentModal() {
            const modal = document.querySelector('.document-modal');
            if (modal) {
                modal.remove();
            }
        }
        
        // Fonctions d'importation
        function importDocument() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.pdf,.doc,.docx,.jpg,.jpeg,.png';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert(`Document "${file.name}" sélectionné pour importation.\nFonctionnalité d'importation en cours de développement.`);
                }
            };
            input.click();
        }
        
        function importMap() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = '.jpg,.jpeg,.png,.pdf,.tiff';
            input.onchange = function(e) {
                const file = e.target.files[0];
                if (file) {
                    alert(`Carte "${file.name}" sélectionnée pour importation.\nFonctionnalité d'importation en cours de développement.`);
                }
            };
            input.click();
        }</script>
</body>
</html>