<x-layout.app :user="$user" title="Home">

  <style>
    .wide-card {
      width: 100%;
      border-radius: 24px;
      background: linear-gradient(135deg, #ffffff, #f1f7ff);
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12);
      transition: .35s;
      cursor: pointer;
      position: relative;
    }

    .wide-card.bg-blue {
      background: linear-gradient(135deg, #DFF3FF, #B3E5FC, #8EDAFB);
    }

    .wide-card.bg-green {
      background: linear-gradient(135deg, #E3FFE8, #BBF7C1, #8AEBA2);
    }

    .icon-big {
      font-size: 80px;
      line-height: 0;
      transition: .35s;
    }

    .arrow {
      font-size: 28px;
      color: #999;
      transition: .35s;
    }

    .wide-card:hover {
      transform: translateY(-7px);
      box-shadow: 0 14px 40px rgba(0, 0, 0, 0.2);
    }

    .wide-card:hover .icon-big {
      transform: scale(1.1) rotate(3deg);
    }

    .wide-card:hover .arrow {
      transform: translateX(10px);
      color: #000;
    }
  </style>

  <div class="container-fluid">
    <h2 class="text-center fw-bolder mb-5 text-uppercase" style="letter-spacing: 5px">main menu</h2>
    <div class="row gy-5">
      <div class="col-12">
        <a href="{{ route('diagnosis') }}" class="text-decoration-none">
          <div class="wide-card d-flex flex-column flex-md-row align-items-center px-4 px-md-5 py-5 bg-blue">

            <div class="icon-big text-primary me-md-4 mb-4 mb-md-0">
              <i class="fa-solid fa-stethoscope"></i>
            </div>

            <div class="flex-grow-1 text-center text-md-start">
              <h2 class="fw-bold m-0 text-dark">Cek Aturan Klaim</h2>
              <p class="text-muted mt-2 mb-0 fs-5">
                Temukan aturan klaim berdasarkan kode ICD
              </p>
            </div>

            <i class="fa-solid fa-chevron-right arrow"></i>
          </div>
        </a>
      </div>

    </div>
    <div class="row gy-5 mt-0">
      <div class="col-12">
        <a href="{{ route('diagnosis') }}" class="text-decoration-none">
          <div class="wide-card d-flex flex-column flex-md-row align-items-center px-4 px-md-5 py-5 bg-green">

            <div class="icon-big text-success me-md-4 mb-4 mb-md-0">
              <i class="fa-solid fa-circle-info"></i>
            </div>

            <div class="flex-grow-1 text-center text-md-start">
              <h2 class="fw-bold m-0 text-dark">Catatan Khusus</h2>
              <p class="text-muted mt-2 mb-0 fs-5">
                Menyediakan proses validasi kode diagnosis pasien secara cepat dan presisi.
              </p>
            </div>

            <i class="fa-solid fa-chevron-right arrow"></i>
          </div>
        </a>
      </div>

    </div>

  </div>

</x-layout.app>