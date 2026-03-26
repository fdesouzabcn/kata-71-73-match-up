<?php

declare(strict_types=1);
 
const TOTAL_CARDS = 16;
const INITIAL_SCORE = 0;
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
        </div> 
    </div> 

    <div class="main-content-wrapper">
            <div class="card-grid">
                <?php 
                    for ($i = 0; $i < TOTAL_CARDS; $i++) { ?>
                    <div class="card">
                        <img src="assets/card-back.jpg" alt="Card face down" class="card-back-image">
                    </div>
                <?php } ?>
    
            </div> 
    </div>
</body>
</html>