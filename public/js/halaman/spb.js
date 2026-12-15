var cleaveBlocks;
document.querySelector("#phone-number") && (cleaveNumeral = new Cleave("#phone-number", { delimiters: [" "], blocks: [4, 4, 4, 1] }));


var count = 1;
function new_link() {
  var count = Date.now(); // Gunakan timestamp agar ID selalu unik
  var e = document.createElement("tr");
  e.id = count;
  e.className = "product";

  var t =
    '<th scope="row" class="product-id"></th><td class="text-start"><div class="mb-2"><label class="visually-hidden" for="productName" >Item</label><select class="form-select " data-choices data-choices-sorting="true" id="productName-' +
    count +
    '" name="barang_id[]"><option selected disabled>Pilih Item</option>';

  // Resolve base path dynamically to support subdirectory hosting
  var pathname = window.location.pathname;
  var basePath = '/';
  if (pathname.includes('/tambah-spb')) {
    basePath = pathname.split('/tambah-spb')[0] + '/';
  } else if (pathname.includes('/edit-spb')) {
    basePath = pathname.split('/edit-spb')[0] + '/';
  }

  var urlKategori = basePath + 'kategori-barang';

  fetch(urlKategori)
    .then(function (response) {
      if (!response.ok) {
        throw new Error('Network response was not ok');
      }
      return response.json();
    })
    .then(function (kategori) {
      kategori.forEach(function (ktg) {
        t += '<option value="' + ktg.id + '">' + ktg.nama_kategori + '</option>';
      });

      t +=
        '</select></div><textarea class="form-control form-control-modern" id="productDetails-' +
        count +
        '" name="deskripsi_item[]" rows="2" placeholder="Deskripsi Item"></textarea></td><td><select class="form-select form-select-modern" id="satuan-' + count + '" name="satuan[]" required><option value="">Pilih</option><option value="Set">Set</option><option value="Pcs">Pcs</option><option value="Kotak">Kotak</option><option value="Blok">Blok</option><option value="Lbr">Lbr</option></select></td><td><input type="number" class="form-control form-control-modern text-center num" id="product-qty-' +
        count +
        '" name="qty[]" value="1" min="1" style="max-width: 80px; margin: 0 auto;"></td><td><div><textarea id="productKeterangan-'
        + count +
        '" class="form-control form-control-modern" name="keterangan[]" rows="2" placeholder="Keterangan"></textarea></div></td><td class="product-removal text-center"><button type="button" class="btn-row-delete" aria-label="Hapus baris item"><i class="ri-delete-bin-line fs-16"></i></button></td>';

      e.innerHTML = t;
      document.getElementById("newlink").appendChild(e);

      // Inisialisasi Choices HANYA pada select yang baru dibuat untuk mencegah error "already initialized"
      var newSelect = document.getElementById('productName-' + count);
      if (newSelect) {
        new Choices(newSelect, {
          placeholderValue: "This is a placeholder set in the config",
          searchPlaceholderValue: "This is a search placeholder",
        });
      }

      resetRow();
    })
    .catch(function (error) {
      console.error('Error fetching kategori barang:', error);
    });
}

// Batas
function remove() {
  // Event delegation pada document sudah menangani seluruh tombol hapus,
  // baik baris yang sudah ada saat halaman dimuat maupun baris baru dari new_link().
}

function resetRow() {
    var tbody = document.getElementById("newlink");
    if (!tbody) return;
    Array.from(tbody.querySelectorAll("tr")).forEach(function (e, t) {
      t += 1;
      var idCell = e.querySelector(".product-id");
      if (idCell) {
        idCell.innerHTML = t;
      }
    });
  }

function removeItem(e) {
      var tbody = document.getElementById("newlink");
      var row = e.target.closest("tr");
      if (!row) return;

      if (tbody && tbody.querySelectorAll("tr").length <= 1) {
        if (typeof Swal !== "undefined") {
          Swal.fire({
            icon: "warning",
            title: "Tidak dapat dihapus",
            text: "Minimal harus ada 1 rincian barang pada SPB.",
            confirmButtonText: "Mengerti",
          });
        } else {
          alert("Minimal harus ada 1 rincian barang pada SPB.");
        }
        return;
      }

      row.remove();
      resetRow();
    }

document.addEventListener("click", function (e) {
      var deleteBtn = e.target.closest("#newlink .product-removal a, #newlink .product-removal button");
      if (!deleteBtn) return;
      e.preventDefault();
      removeItem(e);
    });


  $(document).ready(function () {
    $('.hapus-btn').on('click', function (e) {
      e.preventDefault();
      var spb_id = $(this).attr('value');
      var delete_url = $(this).attr('data-url');
      $('#spb_id').val(spb_id);

      if (delete_url) {
        $('#deleteForm').attr('action', delete_url);
      } else {
        $('#deleteForm').attr('action', '/delete-spb/' + spb_id); // Update the form action URL dynamically
      }

      $('#deleteModal').modal('show');
    });
  });



// // Mengambil tombol hapus dan menambahkan event listener
// var hapusBtn = document.getElementById('hapus-btn');
// hapusBtn.addEventListener('click', hapus);

