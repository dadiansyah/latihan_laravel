<style>
/* CARD */
.form-card {
    width: 95%;
    max-width: 520px;
    background: rgba(255, 255, 255, 0.92);
    border-radius: 18px;
    padding: 35px;
    box-shadow: 0 25px 45px rgba(0, 0, 0, .25);
    margin: 0 auto;
}

/* TITLE */
.form-title {
    text-align: center;
    margin-bottom: 25px;
}

.form-title h2 a {
    color: #1d4ed8;
    text-decoration: none;
}

.form-title h3 {
    margin: 5px 0 0;
    color: #334155;
}

/* BACK */
.btn-back {
    display: inline-block;
    margin-bottom: 20px;
    color: #2563eb;
    text-decoration: none;
    font-size: 14px;
}

.btn-back:hover {
    text-decoration: underline;
}

/* FORM */
.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-size: 14px;
    font-weight: 500;
    display: block;
}

.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 11px;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    margin-top: 6px;
    transition: .3s;
    font-family: 'Poppins', sans-serif;
}

.form-group input:focus,
.form-group textarea:focus,
.form-group select:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .3);
    transform: scale(1.02);
}

.form-group textarea {
    resize: none;
    height: 80px;
}

/* BUTTON */
.btn-submit {
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #2563eb, #60a5fa);
    border: none;
    color: white;
    font-size: 15px;
    border-radius: 10px;
    cursor: pointer;
    transition: .3s;
}

.btn-submit:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 20px rgba(0, 0, 0, .3);
}

.icon {
    margin-right: 6px;
}
</style>

<div class="form-card">
    <div class="form-title">
        <h2>
            <a href="https://www.agussuratna.net">
                <i class="fa-solid fa-globe"></i> www.agussuratna.net
            </a>
        </h2>
        <h3><i class="<?php echo e($icon); ?>"></i> <?php echo e($title); ?></h3>
    </div>

    <a href="<?php echo e($backUrl); ?>" class="btn-back">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>

    <?php echo e($slot); ?>

</div><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/components/form-card.blade.php ENDPATH**/ ?>