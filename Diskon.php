<form action="/diskon/hitung" method="post">
    Total Belanja:
    <input type="number" name="total"><br><br>
    <button type="submit">Hitung</button>
</form>

<?php if(isset($bayar)): ?>
<p>Total: Rp<?= $total ?></p>
<p>Diskon: <?= $diskon ?>%</p>
<p>Bayar: Rp<?= $bayar ?></p>
<?php endif; ?>
