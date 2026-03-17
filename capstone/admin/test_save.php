<?php
// admin/test_save.php
require_once '../database/db_config.php';
requireAdmin();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Save</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #1a2634; color: white; }
        .container { max-width: 800px; margin: 0 auto; background: #2d3a4a; padding: 20px; border-radius: 10px; }
        button { padding: 10px 20px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; margin: 5px; }
        pre { background: #1a2634; padding: 10px; border-radius: 5px; overflow: auto; color: #0f0; }
        .success { color: #0f0; }
        .error { color: #f00; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Test Save Rooms</h1>
        
        <div style="margin: 20px 0;">
            <button onclick="testSave()">Test Save (Update Room 1)</button>
            <button onclick="testGet()">Test Get Rooms</button>
            <button onclick="testDirect()">Test Direct Update</button>
        </div>
        
        <h3>Result:</h3>
        <pre id="result">Click a button to test...</pre>
        
        <h3>Debug Info:</h3>
        <pre id="debug"></pre>
    </div>

    <script>
    function testSave() {
        // Try to update room ID 1
        const testData = [{
            id: 1,  // existing room ID
            name: 'MAIN BUILDING',
            icon: 'school',
            size: 'medium',
            x: 25,  // new X position
            y: 20   // new Y position
        }];
        
        document.getElementById('debug').textContent = 'Sending: ' + JSON.stringify(testData, null, 2);
        
        fetch('save_rooms.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(testData)
        })
        .then(response => {
            document.getElementById('debug').textContent += '\n\nStatus: ' + response.status;
            return response.text();
        })
        .then(text => {
            document.getElementById('result').textContent = text;
            document.getElementById('debug').textContent += '\n\nResponse: ' + text;
        })
        .catch(error => {
            document.getElementById('result').textContent = 'Error: ' + error.message;
        });
    }
    
    function testGet() {
        fetch('../api/get_rooms.php')
        .then(r => r.json())
        .then(data => {
            document.getElementById('result').textContent = JSON.stringify(data, null, 2);
        })
        .catch(error => {
            document.getElementById('result').textContent = 'Error: ' + error.message;
        });
    }
    
    function testDirect() {
        // Direct database update using GET (for testing only)
        fetch('test_db.php?test_update=1')
        .then(r => r.text())
        .then(text => {
            document.getElementById('result').textContent = text;
        });
    }
    </script>
</body>
</html>