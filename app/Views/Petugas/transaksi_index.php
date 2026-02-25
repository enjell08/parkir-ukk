<?= $this->include('layouts/header') ?>
<?= $this->include('layouts/sidebar_petugas') ?>
<div class="container mt-4">
	<h3>Data Transaksi</h3>

	<a href="<?= base_url('petugas/transaksi/masuk') ?>" 
		class="btn btn-warning mb-3">
		+ Kendaraan Masuk
	</a>
	<table class="table table-dark table-striped table-hover align-middle">
		<thead class="table-dark">
			<tr>
				<th>No</th>
				<th>Plat</th>
				<th>Area</th>
				<th>Masuk</th>
				<th>Keluar</th>
				<th>Status</th>
				<th>Aksi</th>
			</tr>
		</thead>
		<tbody>
			<?php $no=1; foreach($transaksi as $t): ?>
			<tr>
				<td><?= $no++ ?></td>
				<td><?= $t['plat_nomor'] ?></td>
				<td><?= $t['nama_area'] ?></td>
				<td><?= $t['waktu_masuk'] ?></td>
				<td><?= $t['waktu_keluar'] ?? '-' ?></td>
				<td><?= $t['status'] ?></td>
				<td>
					<?php if($t['status'] == 'masuk'): ?>
						<a href="<?= base_url('petugas/transaksi/keluar/'.$t['id_parkir']) ?>"
							class="btn btn-danger btn-sm">
							Keluar
						</a>
					<?php else: ?>
						<a href="<?= base_url('petugas/transaksi/struk/'.$t['id_parkir']) ?>"
							class="btn btn-success btn-sm">
							Struk
						</a>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</tbody>
</table>
</div>

<?= $this->include('layouts/footer') ?>