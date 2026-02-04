<style>
/* CARD CONTAINER */
.container {
    max-width: 1200px;
    margin: auto;
    background: #ffffff;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 25px 50px rgba(0, 0, 0, .25);
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 15px;
}

.title h2 {
    font-size: 22px;
    color: #1e3a8a;
}

.title h3 {
    font-size: 14px;
    color: #64748b;
    margin-top: 4px;
}

/* BUTTON ADD */
.btn-add {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: white;
    padding: 12px 18px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: .3s;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, .3);
}

/* TABLE WRAPPER */
.table-wrapper {
    overflow-x: auto;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
    min-width: 950px;
}

/* HEADER CELL */
th {
    background: #1e40af;
    color: white;
    text-align: left;
    padding: 14px;
    font-size: 14px;
}

/* BODY CELL */
td {
    padding: 14px;
    font-size: 14px;
    color: #334155;
    border-bottom: 1px solid #e5e7eb;
    max-width: 230px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ROW */
tr:hover {
    background: #f1f5ff;
}

/* ACTION */
.action {
    display: flex;
    gap: 8px;
}

/* BUTTONS */
.btn-edit {
    background: #3b82f6;
    color: white;
    padding: 7px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-delete {
    background: #ef4444;
    color: white;
    padding: 7px 12px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    display: flex;
    align-items: center;
    gap: 5px;
}

.btn-edit:hover {
    background: #1d4ed8;
}

.btn-delete:hover {
    background: #b91c1c;
}

/* MOBILE */
@media(max-width:768px) {
    .title h2 {
        font-size: 18px;
    }

    td, th {
        font-size: 13px;
    }
}
</style>

<div class="container">
    <!-- HEADER -->
    <div class="header">
        <div class="title">
            <h2><i class="<?php echo e($icon); ?>"></i> <?php echo e($title); ?></h2>
            <h3><?php echo e($subtitle); ?></h3>
        </div>

        <a href="<?php echo e($addUrl); ?>" class="btn-add">
            <i class="fa-solid fa-plus"></i>
            <?php echo e($addText); ?>

        </a>
    </div>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <?php echo e($slot); ?>

        </table>
    </div>
</div>

<script>
function confirmDelete() {
    return confirm("Apakah Anda yakin ingin menghapus data ini?");
}
</script><?php /**PATH E:\proyek laravel\latihan_laravel\resources\views/components/table-card.blade.php ENDPATH**/ ?>