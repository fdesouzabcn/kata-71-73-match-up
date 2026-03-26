<?php

declare(strict_types=1);

const TOTAL_CARDS = 16;
const INITIAL_SCORE = 0;

$animals = ['deer', 'fox', 'hippo', 'lion', 'monkey', 'rhino', 'tiger', 'zebra'];
$pairs = array_merge($animals, $animals);
shuffle($pairs);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Match Up Game</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

    <div class="header-wrapper">
        <div class="title">
            <h1>Match-Up</h1>
        </div>
        <div class="scoreboard-container">
            <div class="scoreboard">
                <span class="score-label">Score</span>
                <span class="score-value"><?php echo INITIAL_SCORE; ?></span>
            </div>
            <div class="scoreboard">
                <span class="score-label">Time</span>
                <span class="score-value" id="timer">0s</span>
            </div>
        </div>
    </div>

    <div class="main-content-wrapper">
        <div class="card-grid">
            <?php for ($i = 0; $i < TOTAL_CARDS; $i++) : ?>
                <div class="card" data-card-id="<?php echo $pairs[$i]; ?>">
                    <div class="card-inner">
                        <div class="card-front">
                            <img src="assets/card-back.jpg" alt="Card face down">
                        </div>
                        <div class="card-back">
                            <img src="assets/<?php echo $pairs[$i]; ?>.png"
                                 alt="<?php echo ucfirst($pairs[$i]); ?>">
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>

    <script src="cards.js"></script>
</body>
</html>