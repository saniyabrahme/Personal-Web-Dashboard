<?php
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "reflexion";

    $conn = mysqli_connect($db_server, $db_user, $db_pass, $db_name);

    if($conn) {
        
    }
    else {
        echo "Failure";
    }

    $sql_create_table = "

        CREATE TABLE IF NOT EXISTS login_info (
            id INT(11) NOT NULL AUTO_INCREMENT,
            name VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            username VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            password VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            
            PRIMARY KEY (id),
            UNIQUE KEY username (username)
        );

        CREATE TABLE IF NOT EXISTS files_table (
            file_id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            file_name VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            file_type VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            file_path TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            file_size INT(11) NOT NULL,
            associated_note_id INT(11) NOT NULL,
            uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            is_deleted TINYINT(1) NOT NULL,
            
            PRIMARY KEY (file_id),
            KEY (user_id),
            KEY (associated_note_id),

            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS journals_table (
            entry_id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            title TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            content TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            
            PRIMARY KEY (entry_id),
            KEY (user_id),

            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS notes_table (
            note_id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            title TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            content TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (note_id),
            KEY user_id (user_id),

            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS tasks_table (
            task_id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            title TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            description TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            priority VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            due_date DATE NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (task_id),
            KEY user_id (user_id),

            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS user_table (
            user_id INT(11) NOT NULL AUTO_INCREMENT,
            name VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            email VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            password VARCHAR(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (user_id),
            UNIQUE KEY email (email),
            UNIQUE KEY password (password),

            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS budget (
            id INT(11) NOT NULL AUTO_INCREMENT,
            user_id INT(11) NOT NULL,
            total_budget DOUBLE NOT NULL,
            remaining_balance DOUBLE NOT NULL,
            total_expenses DOUBLE NOT NULL,
            PRIMARY KEY (id),
            
            FOREIGN KEY (user_id) REFERENCES login_info(id)
        );

        CREATE TABLE IF NOT EXISTS expenses (
            expense_id INT(11) NOT NULL AUTO_INCREMENT,
            budget_id INT(11) NOT NULL,
            user_id INT(11) NOT NULL,
            expense_description TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
            expense_amount DOUBLE NOT NULL,
            PRIMARY KEY (expense_id),
            
            FOREIGN KEY (user_id) REFERENCES login_info(id),
            FOREIGN KEY (budget_id) REFERENCES budget(id)
        );
    ";

    if (mysqli_multi_query($conn, $sql_create_table)) {
        do {
            /* store first result set */
            if ($result = mysqli_store_result($conn)) {
                mysqli_free_result($result);
            }
        } while (mysqli_next_result($conn)); // flush the result sets
    }
?>