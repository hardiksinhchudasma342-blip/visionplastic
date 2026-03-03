<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Bexon + Framed Modal Demo</title>
  <link rel="stylesheet" href="assets/css/main.css">
  <!-- Bootstrap 5 CSS -->
  <style>
    /* ===== Overlay ===== */
    #overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.6);
      opacity: 0;
      visibility: hidden;
      transition: opacity .3s ease;
      z-index: 998;
    }

    /* ===== Modal Wrapper ===== */
    .modal {
      position: fixed;
      top: 45px;
      left: 50%;
      transform: translate(-50%, -60%);
      opacity: 0;
      visibility: hidden;
      z-index: 999;
      transition: opacity .35s ease, transform .35s ease;
      width: 100%;
    }

    /* ===== Modal Box ===== */
    .modal-content {
      background: #fff;
      width: 100%;
      padding: 25px 0;
      border-radius: 12px;
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: row;
      justify-content: center;
      align-items: center;
      gap: 25px;
    }

    .close-btn {
      top: 10px;
      right: 15px;
      background: var(--tj-color-common-white);
      color: var(--tj-color-theme-primary);
      border: 1px solid var(--tj-color-theme-primary);
      padding: 6px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 14px;
      transition: background .2s ease;
    }

    .close-btn:hover {
      background: var(--tj-color-theme-primary);
      color: var(--tj-color-common-white);
      border: none;
    }

    /* ===== MDB FRAME EFFECT ===== */
    .modal-content::before,
    .modal-content::after {
      content: "";
      position: absolute;
      inset: 0;
      border-radius: 12px;
      border: 3px solid var(--tj-color-theme-primary);
      opacity: 0;
      transform: scale(0.8);
      transition: all .35s ease;
      pointer-events: none;
    }

    .modal.show .modal-content::before,
    .modal.show .modal-content::after {
      opacity: 1;
      transform: scale(1);
    }

    /* ===== When active ===== */
    .modal.show {
      visibility: visible;
      opacity: 1;
      transform: translate(-50%, -50%);
    }

    #overlay.show {
      visibility: visible;
      opacity: 1;
    }
  </style>
</head>

<body>

  <button id="openModalBtn" class="open-btn">Open Frame Modal</button>

  <div id="overlay"></div>

  <div id="frameModal" class="modal">
    <div class="modal-content">
      <h2>Frame Modal</h2>
      <p>This is a pure HTML & CSS modal with MDB-style frame animation.</p>
      <button class="close-btn">Close</button>

    </div>
  </div>
  <script>
    const modal = document.getElementById("frameModal");
    const overlay = document.getElementById("overlay");
    const openBtn = document.getElementById("openModalBtn");
    const closeBtn = document.querySelector(".close-btn");


    openBtn.onclick = () => {
      modal.classList.add("show");
      overlay.classList.add("show");
    };

    closeBtn.onclick = () => {
      modal.classList.remove("show");
      overlay.classList.remove("show");
    };

    overlay.onclick = () => {
      modal.classList.remove("show");
      overlay.classList.remove("show");
    };
  </script>
</body>

</html>