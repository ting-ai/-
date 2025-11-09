<?php
// 包含配置文件
require_once 'api/config.php';
require_once 'api/auth_functions.php';

// 测试函数
function testBudgetHistoryAPI() {
    global $conn;
    
    echo "=== 预算历史API测试 ===\n\n";
    
    try {
        // 获取第一个用户ID作为测试
        $userStmt = $conn->query("SELECT id FROM users LIMIT 1");
        $userId = $userStmt->fetchColumn();
        
        if (!$userId) {
            echo "错误: 未找到用户\n";
            return;
        }
        
        echo "使用用户ID: $userId\n\n";
        
        // 直接执行获取历史月度预算的代码
        $stmt = $conn->prepare("
            SELECT year, month, amount
            FROM monthly_budgets
            WHERE user_id = ?
            ORDER BY year DESC, month DESC
            LIMIT 12
        ");
        $stmt->execute([$userId]);
        $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 检查结果
        echo "查询结果:\n";
        if (empty($history)) {
            echo "未找到历史预算数据\n";
        } else {
            echo "找到 " . count($history) . " 条历史预算记录:\n";
            foreach ($history as $budget) {
                echo "- {$budget['year']}年{$budget['month']}月: ¥{$budget['amount']}\n";
            }
        }
        
        // 检查SQL错误
        echo "\nSQL错误信息: " . ($stmt->errorInfo()[2] ?? "无错误") . "\n";
        
        // 测试添加一条记录
        echo "\n=== 测试添加一条历史预算记录 ===\n";
        
        // 获取当前年月
        $currentYear = date('Y');
        $currentMonth = date('n');
        
        // 检查是否已存在相同年月的记录
        $checkStmt = $conn->prepare("
            SELECT id FROM monthly_budgets 
            WHERE user_id = ? AND year = ? AND month = ?
        ");
        $checkStmt->execute([$userId, $currentYear, $currentMonth]);
        $exists = $checkStmt->fetchColumn();
        
        if ($exists) {
            echo "记录已存在，将更新金额\n";
            $updateStmt = $conn->prepare("
                UPDATE monthly_budgets
                SET amount = ?
                WHERE id = ?
            ");
            $updateStmt->execute([rand(1000, 5000), $exists]);
            echo "更新成功\n";
        } else {
            echo "记录不存在，将创建新记录\n";
            $insertStmt = $conn->prepare("
                INSERT INTO monthly_budgets (user_id, year, month, amount)
                VALUES (?, ?, ?, ?)
            ");
            $insertStmt->execute([$userId, $currentYear, $currentMonth, rand(1000, 5000)]);
            echo "插入成功，新记录ID: " . $conn->lastInsertId() . "\n";
        }
        
    } catch (PDOException $e) {
        echo "数据库错误: " . $e->getMessage() . "\n";
    } catch (Exception $e) {
        echo "一般错误: " . $e->getMessage() . "\n";
    }
}

// 执行测试
testBudgetHistoryAPI(); 