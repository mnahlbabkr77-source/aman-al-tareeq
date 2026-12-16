<?php

function sanitizeInput(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function calculateGrade(float $total): array
{
    if ($total < 50) {
        return ['status' => 'راسب', 'grade' => 'راسب'];
    }

    if ($total >= 90) {
        $grade = 'ممتاز';
    } elseif ($total >= 75) {
        $grade = 'جيد جداً';
    } elseif ($total >= 65) {
        $grade = 'جيد';
    } else {
        $grade = 'مقبول';
    }

    return ['status' => 'ناجح', 'grade' => $grade];
}

$rawName  = $_GET['name'] ?? 'طالب';
$rawScore = $_GET['score'] ?? null;
$rawExtra = $_GET['extra'] ?? 0;

if (!is_numeric($rawScore)) {
    echo '<p>يرجى إدخال درجة رقمية صحيحة.</p>';
    exit;
}

$score = (float) $rawScore;
$extra = is_numeric($rawExtra) ? (float) $rawExtra : 0.0;
$total = min(100.0, max(0.0, $score + $extra));

$name   = sanitizeInput((string) $rawName);
$result = calculateGrade($total);

echo '<div class="result-card">';
echo '<p><strong>الطالب:</strong> ' . $name . '</p>';
echo '<p><strong>المجموع:</strong> ' . $total . '</p>';
echo '<p><strong>الحالة:</strong> ' . $result['status'] . '</p>';
echo '<p><strong>التقدير:</strong> ' . $result['grade'] . '</p>';
echo '</div>';