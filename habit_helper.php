<?php
function getHabitStreak(mysqli $conn, int $uid, int $hid): int {
    $sql = "SELECT progress_date FROM progress WHERE uid = ? AND hid = ? AND progress_status = 'Done' ORDER BY progress_date DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $uid, $hid);
    $stmt->execute();
    $res = $stmt->get_result();

    $dates = [];
    while ($r = $res->fetch_assoc()) {
        $dates[] = $r['progress_date'];
    }
    $stmt->close();

    if (empty($dates)) {
        return 0;
    }

    $todayStr = (new DateTime())->format('Y-m-d');
    $yesterdayStr = (new DateTime('-1 day'))->format('Y-m-d');

    $first = $dates[0];
    if ($first === $todayStr) {
        $checkDate = new DateTime($todayStr);
    } elseif ($first === $yesterdayStr) {
        $checkDate = new DateTime($yesterdayStr);
    } else {
        return 0;
    }

    $streak = 0;
    foreach ($dates as $dateStr) {
        if ($dateStr === $checkDate->format('Y-m-d')) {
            $streak++;
            $checkDate->modify('-1 day');
        } else {
            break;
        }
    }
    return $streak;
}
?>
