document.addEventListener('DOMContentLoaded', function () {
  const spjSelect = document.querySelector('select[name="spj"]');
  const nomorSpjInput = document.querySelector('input[name="nomor_spj"]');
  const bbmInput = document.querySelector('input[name="biaya_bahan_bakar"]');

  function fetchNomorSpj(spjValue) {
    if (!spjValue || !nomorSpjInput) {
      if (nomorSpjInput) nomorSpjInput.value = '';
      return;
    }

    const baseUrl = (spjSelect && spjSelect.dataset.generateUrl)
      ? spjSelect.dataset.generateUrl
      : '/generate-spj-number';

    fetch(`${baseUrl}?spj=${encodeURIComponent(spjValue)}`, {
      headers: { 'Accept': 'application/json' }
    })
      .then(response => {
        if (!response.ok) {
          throw new Error('HTTP ' + response.status);
        }
        return response.json();
      })
      .then(data => {
        if (data && data.nomor_spj) {
          nomorSpjInput.value = data.nomor_spj;
        }
      })
      .catch(err => {
        console.error('Error fetching nomor SPJ:', err);
      });
  }

  if (spjSelect && nomorSpjInput) {
    spjSelect.addEventListener('change', function () {
      fetchNomorSpj(this.value);
    });

    // Jika pilihan perusahaan sudah terisi tapi nomor SPJ masih kosong (mis. setelah redirect validasi)
    if (spjSelect.value && !nomorSpjInput.value.trim()) {
      fetchNomorSpj(spjSelect.value);
    }
  }

  // Format ribuan otomatis (titik) untuk Biaya Bahan Bakar (BBM)
  function formatRupiahDots(raw) {
    const digits = String(raw || '').replace(/\D/g, '');
    if (!digits) return '';
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  if (bbmInput) {
    if (bbmInput.value) {
      bbmInput.value = formatRupiahDots(bbmInput.value);
    }
    bbmInput.addEventListener('input', function () {
      const formatted = formatRupiahDots(this.value);
      this.value = formatted;
    });
  }
});





 
