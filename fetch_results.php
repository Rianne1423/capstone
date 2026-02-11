<?php
include 'config.php';
session_start();

if (isset($_POST['searchInput'])) {
    $searchInput = trim($_POST['searchInput']);
    if ($searchInput === '') exit;

    $stmt = $conn->prepare(" 
        SELECT english_word, english_meaning, english_example, tagalog_word, tagalog_meaning, tagalog_example, 
               cebuano_word, cebuano_meaning, cebuano_example, hiligaynon_word, hiligaynon_meaning, hiligaynon_example
        FROM translations 
        WHERE tagalog_word LIKE ? OR english_word LIKE ? OR cebuano_word LIKE ? OR hiligaynon_word LIKE ?
        LIMIT 5
    ");
    $searchTerm = "%$searchInput%";
    $stmt->bind_param("ssss", $searchTerm, $searchTerm, $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    $searchResults = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    if (!empty($searchResults)) {
        // Just take the first result for your specific card layout
        $row = $searchResults[0];
        foreach (['english', 'tagalog', 'cebuano', 'hiligaynon'] as $lang) {
            ?>
            <div class="result-container">
                <h5>
                    <?= ucfirst($lang) ?>: <?= htmlspecialchars($row[$lang.'_word'] ?? '') ?>
                    <button class="btn btn-secondary btn-sm play-voice" data-text="<?= htmlspecialchars($row[$lang.'_word'] ?? '') ?>">🔊</button>
                </h5>
                <p><strong>Meaning:</strong> <?= htmlspecialchars($row[$lang.'_meaning'] ?? 'No translation available.') ?>
                    <button class="btn btn-secondary btn-sm play-voice" data-text="<?= htmlspecialchars($row[$lang.'_meaning'] ?? '') ?>">🔊</button></p>
                <p><strong>Example:</strong> <?= htmlspecialchars($row[$lang.'_example'] ?? 'No example available.') ?>
                    <button class="btn btn-secondary btn-sm play-voice" data-text="<?= htmlspecialchars($row[$lang.'_example'] ?? '') ?>">🔊</button></p>
            </div>
            <?php
        }
    } else {
        echo '<p class="text-center">No results found for "'.htmlspecialchars($searchInput).'".</p>';
    }
}