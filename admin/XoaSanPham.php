<!doctype html>
<html lang="vi">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xóa sản phẩm</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="XoaSanPham.css" />
  </head>
  <body>
    <div class="overlay">
      <div class="modal">
        <div class="modal-content">
          <!-- Header Icon -->
          <div class="modal-header">
            <div class="icon-circle">
              <svg viewBox="0 0 24.02 28" class="delete-icon">
                <path
                  d="M9.48222 9.625L12.01 12.1528L14.5378 9.625L15.8989 10.9861L13.3711 13.5139L15.8989 16.0417L14.5378 17.4028L12.01 14.875L9.48222 17.4028L8.12111 16.0417L10.6489 13.5139L8.12111 10.9861L9.48222 9.625ZM7.14889 5.25C6.61417 5.25 6.15641 5.44039 5.77562 5.82118C5.39484 6.20197 5.20444 6.65972 5.20444 7.19444V19.8333H4.23222V21.7778H9.09333V22.75H14.9267V21.7778H19.7878V19.8333H18.8156V7.19444C18.8156 6.65972 18.6252 6.20197 18.2444 5.82118C17.8636 5.44039 17.4058 5.25 16.8711 5.25H7.14889ZM16.8711 19.8333H7.14889V7.19444H16.8711V19.8333Z"
                  fill="#DC2626"
                />
              </svg>
            </div>
            <h2 class="modal-title">Xóa sản phẩm</h2>
          </div>

          <!-- Body -->
          <div class="modal-body">
            <div class="modal-description">
              <p>
                Bạn sắp xóa sản phẩm
                <span class="highlight">"Vòng cổ chuông màu xanh S"</span>
              </p>
              <p>(SKU: COL-BLU-02). Hành động này không thể hoàn tác.</p>
            </div>

            <label class="confirmation-box">
              <input type="checkbox" class="custom-checkbox-input" />
              <div class="custom-checkbox-display"></div>
              <span class="label-text">Tôi xác nhận muốn xóa sản phẩm này</span>
            </label>
          </div>

          <!-- Footer / Actions -->
          <div class="modal-actions">
            <button class="btn btn-cancel">Hủy</button>
            <button class="btn btn-delete">
              <a
                href="QuanLySanPham.php"
                style="color: white; text-decoration: none"
                >Xóa sản phẩm</a
              >
            </button>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
