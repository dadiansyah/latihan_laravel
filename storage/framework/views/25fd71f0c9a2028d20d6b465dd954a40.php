<style>
/* CONTAINER */
.form-container {
    width: 95%;
    max-width: 1000px;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    box-shadow: 0 25px 50px rgba(0, 0, 0, .3);
    margin: 0 auto;
}

/* LEFT */
.form-left {
    width: 50%;
    background: white;
    padding: 40px;
    overflow-y: auto;
}

/* RIGHT */
.form-right {
    width: 50%;
    background: linear-gradient(135deg, #2563eb, #3b82f6, #60a5fa);
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 40px;
}

/* TITLES */
.form-left h2 {
    color: #1d4ed8;
    margin-bottom: 5px;
}

.form-left h3 {
    color: #475569;
    margin-bottom: 25px;
}

.form-right i {
    font-size: 110px;
    margin-bottom: 20px;
    animation: float 4s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0) }
    50% { transform: translateY(-15px) }
    100% { transform: translateY(0) }
}

/* FORM */
.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-weight: 500;
    font-size: 14px;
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
    resize: vertical;
    min-height: 80px;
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

/* LINK */
.btn-back {
    display: inline-block;
    margin-bottom: 15px;
    color: #2563eb;
    text-decoration: none;
}

.btn-back:hover {
    text-decoration: underline;
}

/* RESPONSIVE */
@media(max-width:768px) {
    .form-container {
        flex-direction: column;
    }
    .form-left, .form-right {
        width: 100%;
    }
}
</style>

<div class="form-container">
    <!-- FORM -->
    <div class="form-left">
        <h2>www.agussuratna.net</h2>
        <h3><?php echo e($formTitle); ?></h3>

        <a href="<?php echo e($backUrl); ?>" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

        <?php echo e($slot); ?>

    </div>

    <!-- DECORATION -->
    <div class="form-right">
        <i class="<?php echo e($icon); ?>"></i>
        <h1><?php echo e($rightTitle); ?></h1>
        <p><?php echo e($rightSubtitle); ?></p>
    </div>
</div><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/components/form-split.blade.php ENDPATH**/ ?>