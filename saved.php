<?php
require __DIR__ . '/auth.php';

if (!current_user()) {
    header('Location: login.php');
    exit;
}

page_top('My Saved Pics', 'saved.php', '<script src="saved.js" defer="defer"></script>');
?>
    <h1 id="contactH1">My Saved Pics</h1>
    <div class="saved-page" data-csrf="<?= e(csrf_token()) ?>">
        <div id="dropZone" class="drop-zone" tabindex="0">
            <p><strong>Drag &amp; drop pictures here</strong></p>
            <p>Drop image files from your computer, or drag a picture from the
               <a href="inspiration.html" target="_blank">Inspiration Pics</a> page (open it in another tab) or Pinterest (open one picture in another tab).</p>
            <button type="button" id="browseBtn">Or choose files</button>
            <input type="file" id="fileInput" accept="image/*" multiple="multiple" hidden="hidden" />
        </div>
        <p id="savedStatus" class="saved-status" role="status"></p>
        <div id="savedGrid" class="saved-grid"></div>
    </div>
<?php page_bottom();
