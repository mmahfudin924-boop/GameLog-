<?= $this->extend('Layouts/main') ?>

<?= $this->section('content') ?>

<div class="row g-4">
    <div class="col-lg-7">
        <h1 class="h3">Komunitas Discord</h1>
        <p class="lead">Ngobrol, bagikan review, dan cari teman main bareng di server Discord kami.</p>

        <?php if ($invite): ?>
            <a href="<?= esc($invite, 'attr') ?>" class="btn btn-primary btn-lg mb-4" target="_blank" rel="noopener noreferrer">
                Gabung Discord
            </a>
        <?php else: ?>
            <div class="alert alert-warning">Link undangan belum diatur.</div>
        <?php endif; ?>

        <h2 class="h5">Isi server</h2>
        <ul>
            <li><strong>#pengumuman</strong>: kabar artikel dan game baru dari website</li>
            <li><strong>#forum-review</strong>: diskusi dan review game</li>
            <li><strong>#screenshot</strong>: pamer hasil mainmu</li>
            <li><strong>#cari-teman-main</strong>: ajak teman main bareng</li>
        </ul>

        <h2 class="h5 mt-4">Aturan singkat</h2>
        <ol>
            <li>Saling menghormati, tanpa ujaran kebencian atau pelecehan.</li>
            <li>Beri peringatan spoiler untuk cerita game.</li>
            <li>Dilarang membagikan game bajakan atau akun curian.</li>
        </ol>
    </div>

    <div class="col-lg-5">
        <?php if ($serverId !== '' && ctype_digit($serverId)): ?>
            <iframe src="https://discord.com/widget?id=<?= esc($serverId, 'attr') ?>&theme=dark"
                    width="100%" height="500" title="Widget server Discord"
                    sandbox="allow-popups allow-popups-to-escape-sandbox allow-same-origin allow-scripts"
                    style="border: 0; border-radius: .5rem;"></iframe>
        <?php else: ?>
            <div class="alert alert-info">Widget Discord belum diatur.</div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
