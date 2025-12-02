<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }
        
        header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        h1 {
            color: #4a5568;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .back-button {
            display: inline-block;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 10px;
            transition: background 0.3s ease;
        }
        
        .back-button:hover {
            background: #5a67d8;
        }
        
        .tables {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .table-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .table-container h2 {
            color: #4a5568;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #f7fafc;
            color: #4a5568;
            font-weight: 600;
            text-align: left;
            padding: 12px 15px;
            border-bottom: 2px solid #e2e8f0;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        tr:hover {
            background: #f7fafc;
        }
        
        .status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .status-success {
            background: #c6f6d5;
            color: #22543d;
        }
        
        .status-error {
            background: #fed7d7;
            color: #9b2c2c;
        }
        
        .query-form {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }
        
        .query-form h2 {
            color: #4a5568;
            margin-bottom: 20px;
        }
        
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
            margin-bottom: 15px;
        }
        
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        button:hover {
            background: #5a67d8;
        }
        
        .query-result {
            background: #f7fafc;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
            border-left: 4px solid #667eea;
        }
        
        .query-result h3 {
            color: #4a5568;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .tables {
                grid-template-columns: 1fr;
            }
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-database"></i> Database Test Page</h1>
            <p>Test your MariaDB connection and view sample data</p>
            <a href="/" class="back-button"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </header>
        
        <?php
        // Function to test database connection
        function testConnection($host, $user, $pass, $db) {
            try {
                $conn = new mysqli($host, $user, $pass, $db);
                if ($conn->connect_error) {
                    throw new Exception("Connection failed: " . $conn->connect_error);
                }
                return $conn;
            } catch (Exception $e) {
                return false;
            }
        }
        
        // Test app_db connection
        $app_db = testConnection('mariadb', 'app_user', 'userpassword', 'app_db');
        
        // Test root connection for test_db
        $test_db = testConnection('mariadb', 'root', 'rootpassword', 'test_db');
        ?>
        
        <div class="tables">
            <?php if ($app_db): ?>
            <div class="table-container">
                <h2><i class="fas fa-users"></i> Users Table (app_db)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $app_db->query("SELECT * FROM users ORDER BY id");
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . $row['created_at'] . "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <div style="margin-top: 15px;">
                    <span class="status status-success">
                        <i class="fas fa-check-circle"></i> Connected to app_db
                    </span>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($test_db): ?>
            <div class="table-container">
                <h2><i class="fas fa-box"></i> Products Table (test_db)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $test_db->query("SELECT * FROM products ORDER BY id");
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row['id'] . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>$" . number_format($row['price'], 2) . "</td>";
                                echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                                echo "</tr>";
                            }
                        }
                        ?>
                    </tbody>
                </table>
                <div style="margin-top: 15px;">
                    <span class="status status-success">
                        <i class="fas fa-check-circle"></i> Connected to test_db
                    </span>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if (!$app_db || !$test_db): ?>
        <div class="query-form" style="background: #fed7d7; border-left: 4px solid #e53e3e;">
            <h2><i class="fas fa-exclamation-triangle"></i> Connection Error</h2>
            <p>Unable to connect to one or more databases. Please check:</p>
            <ul style="margin: 15px 0 15px 20px;">
                <li>MariaDB container is running</li>
                <li>Database credentials are correct</li>
                <li>Wait for MariaDB to fully initialize (it may take a minute on first run)</li>
            </ul>
            <p>You can check container logs with: <code>docker-compose logs mariadb</code></p>
        </div>
        <?php endif; ?>
        
        <div class="query-form">
            <h2><i class="fas fa-terminal"></i> Test SQL Query</h2>
            <form method="post">
                <textarea name="sql_query" placeholder="Enter SQL query (e.g., SHOW TABLES FROM app_db)"><?php 
                    echo isset($_POST['sql_query']) ? htmlspecialchars($_POST['sql_query']) : 'SHOW TABLES FROM app_db';
                ?></textarea>
                <button type="submit"><i class="fas fa-play"></i> Execute Query</button>
            </form>
            
            <?php
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sql_query']) && $app_db) {
                $query = $_POST['sql_query'];
                echo '<div class="query-result">';
                echo '<h3><i class="fas fa-list"></i> Query Results</h3>';
                echo '<p><strong>Query:</strong> <code>' . htmlspecialchars($query) . '</code></p>';
                
                $result = $app_db->query($query);
                
                if ($result === TRUE) {
                    echo '<p><span class="status status-success">Query executed successfully</span></p>';
                    if ($app_db->affected_rows > 0) {
                        echo '<p>Affected rows: ' . $app_db->affected_rows . '</p>';
                    }
                } elseif ($result) {
                    if ($result->num_rows > 0) {
                        echo '<table>';
                        echo '<thead><tr>';
                        // Get column names
                        $fields = $result->fetch_fields();
                        foreach ($fields as $field) {
                            echo '<th>' . htmlspecialchars($field->name) . '</th>';
                        }
                        echo '</tr></thead>';
                        echo '<tbody>';
                        
                        // Reset pointer
                        $result->data_seek(0);
                        
                        // Get data
                        while($row = $result->fetch_row()) {
                            echo '<tr>';
                            foreach ($row as $cell) {
                                echo '<td>' . htmlspecialchars($cell) . '</td>';
                            }
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                        echo '<p>Rows returned: ' . $result->num_rows . '</p>';
                    } else {
                        echo '<p>Query executed successfully but returned no results.</p>';
                    }
                } else {
                    echo '<p><span class="status status-error">Error: ' . htmlspecialchars($app_db->error) . '</span></p>';
                }
                
                echo '</div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
