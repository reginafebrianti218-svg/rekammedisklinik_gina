<!-- components/searchbar.php -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <form class="d-flex" method="GET" action="">
        <input 
            type="text" 
            name="keyword" 
            class="form-control me-2" 
            placeholder="🔍 Cari data..." 
            value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>"
            style="max-width: 250px;"
        >
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i> Cari
        </button>
    </form>
</div>
<hr>
