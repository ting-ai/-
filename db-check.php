<?php
// 数据库配置
$host = 'localhost';
$dbname = 'personal_finance';
$username = 'root';
$password = 'Z34286458x.';

try {
    // 创建PDO连接
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    
    // 设置PDO错误模式为异常
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== 数据库连接成功 ===\n\n";
    
    // 显示所有表
    echo "=== 数据库表列表 ===\n";
    $tables = $conn->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        echo "- $table\n";
    }
    echo "\n";
    
    // 检查monthly_budgets表是否存在
    $monthlyBudgetTableExists = in_array('monthly_budgets', $tables);
    echo "monthly_budgets表" . ($monthlyBudgetTableExists ? "存在" : "不存在") . "\n\n";
    
    // 如果monthly_budgets表存在，显示表结构
    if ($monthlyBudgetTableExists) {
        echo "=== monthly_budgets表结构 ===\n";
        $structure = $conn->query("DESCRIBE monthly_budgets")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($structure as $column) {
            echo "- {$column['Field']} ({$column['Type']})" . 
                 ($column['Key'] == 'PRI' ? ' PRIMARY KEY' : '') . 
                 ($column['Null'] == 'NO' ? ' NOT NULL' : '') . 
                 "\n";
        }
        echo "\n";
        
        // 检查表中是否有数据
        $count = $conn->query("SELECT COUNT(*) FROM monthly_budgets")->fetchColumn();
        echo "monthly_budgets表中有 $count 条记录\n\n";
        
        // 如果有数据，显示部分数据
        if ($count > 0) {
            echo "=== monthly_budgets表数据示例 ===\n";
            $data = $conn->query("SELECT * FROM monthly_budgets LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($data as $row) {
                echo "记录ID: {$row['id']}, 用户ID: {$row['user_id']}, " . 
                     "年份: {$row['year']}, 月份: {$row['month']}, " . 
                     "金额: {$row['amount']}\n";
            }
        }
    }
    
} catch(PDOException $e) {
    echo "数据库连接失败: " . $e->getMessage();
} 