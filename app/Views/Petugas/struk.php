<h3>STRUK PARKIR</h3>
<hr>
Plat: <?= $t['plat_nomor'] ?><br>
Masuk: <?= $t['waktu_masuk'] ?><br>
Keluar: <?= $t['waktu_keluar'] ?><br>
Durasi: <?= $t['durasi_jam'] ?> Jam<br>
Total: Rp <?= number_format($t['biaya_total']) ?><br>

<script>
window.print();
</script>