<style>
    .search-container {
        max-width: 600px;
        margin: auto;
        display: flex;
        align-items: center;
        position: relative;
        border: 1px solid #ccc;
        border-radius: 0.2rem !important;
        overflow: hidden;
    }

    .search-input {
        flex: 1;
        border: none;
        padding: 5px 20px;
        font-size: 12px;
        outline: none;
    }

    .search-btn {
        background: none;
        border: none;
        padding: 0 15px;
        cursor: pointer;
        outline: none;
        position: relative; /* Adjusted for positioning the slash */
    }

    .search-btn:hover,
    .search-btn:focus {
        background-color: #f0f0f0;
    }

    /* Additional styles for the slash */
    .slash {
        width: 1px;
        height: 24px; /* Adjust the height as needed */
        background-color: #ccc;
        position: absolute;
        right: 45px; /* Adjust based on the size of your search button */
    }


    /* Optional: Add transitions for interactive elements */
    .search-input,
    .search-btn {
        transition: all 0.3s;
    }

</style>
<div class="search-container">
    <input type="search" id="search-input" class="search-input form-control form-control-sm" placeholder="{{ $placeholder }}" aria-label="Search" data-bs-toggle="modal" data-bs-target="#{{ $modal }}">
    <button class="search-btn" id="search-btn" aria-label="Search">
            <i class="fas fa-barcode text-secondary"></i>
    </button>
    <div class="slash"></div>
</div>

<script type="text/javascript">
    $('#search-input').on('click', function (){
        search();
    });
</script>
