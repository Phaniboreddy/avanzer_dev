<?php include 'side_bar.php' ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Chunked File Upload (any size)</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="u-p">
  <div class="card">
    <h1>Upload files</h1>
    <p class="lead">Select files — the client will split each into chunks and upload reliably. Works for very large files.</p>

    <div class="row">
      <div class="controls">
        <label for="fileInput">Choose files</label>
        <input id="fileInput" type="file" multiple />
        <div style="display:flex;gap:10px;align-items:center;margin-top:8px">
          <label for="chunkSize">Chunk size (MB)</label>
          <input id="chunkSize" type="number" value="5" min="1" style="width:90px;padding:6px;border-radius:6px;border:1px solid #ddd" />
          <button id="uploadBtn">Start Upload</button>
          <button id="cancelAll" class="btn-small" style="margin-left:8px">Cancel All</button>
        </div>
      </div>
    </div>

    <div class="file-list" id="fileList"></div>
</div>
</body>
</html>
