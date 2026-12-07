// Kullanıcı paneli form kontrolleri
// Başlangıç tarihi seçildiğinde, bitiş tarihinin ondan önceki bir gün seçilmesini engeller
document.addEventListener('DOMContentLoaded', function () {
    const baslangicInput = document.querySelector('input[name="baslangic_tarihi"]');
    const bitisInput = document.querySelector('input[name="bitis_tarihi"]');

    if (baslangicInput && bitisInput) {
        baslangicInput.addEventListener('change', function () {
            bitisInput.min = baslangicInput.value;

            // Eğer daha önce seçilen bitiş tarihi yeni başlangıçtan küçük kaldıysa temizle
            if (bitisInput.value && bitisInput.value < baslangicInput.value) {
                bitisInput.value = baslangicInput.value;
            }
        });
    }
});
