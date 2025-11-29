<!DOCTYPE html>
<html>
<head>
  <title>Popup on Link Click</title>
  <style>
    /* Modal overlay */
    .modal {
      display: none; /* Hidden initially */
      position: fixed;
      z-index: 1;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
    }

    /* Modal content box */
    .modal-content {
      background-color: #fff;
      margin: 15% auto;
      padding: 20px;
      border: 1px solid #888;
      width: 30%;
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    /* Close button */
    .close {
      float: right;
      font-size: 24px;
      font-weight: bold;
      cursor: pointer;
      color: #aaa;
    }

    .close:hover {
      color: black;
    }

    a {
      text-decoration: none;
      font-size: 18px;
      color: #007BFF;
      cursor: pointer;
    }
  </style>
</head>
<body>

<!-- Trigger link -->
<a href="#" id="openPopup">Click here to open popup</a>

<!-- The Modal -->
<div id="popupModal" class="modal">
  <div class="modal-content">
    <span class="close" id="closePopup">&times;</span>
    <h3>Hello!</h3>
    <p>This popup was triggered by clicking a link.</p>
  </div>
</div>

<script>
  const modal = document.getElementById("popupModal");
  const openLink = document.getElementById("openPopup");
  const closeBtn = document.getElementById("closePopup");

  openLink.onclick = function(event) {
    event.preventDefault(); // Prevent page jump
    modal.style.display = "block";
  }

  closeBtn.onclick = function() {
    modal.style.display = "none";
  }

  window.onclick = function(event) {
    if (event.target == modal) {
      modal.style.display = "none";
    }
  }
</script>

</body>
</html>