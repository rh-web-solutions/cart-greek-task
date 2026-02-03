<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cart Greek - Product Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between mb-3">
        <h3>Product Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#productModal">
            + Add Product
        </button>
    </div>

    <table id="productTable" class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Images</th>
                <th width="120">Action</th>
            </tr>
        </thead>
    </table>

</div>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="productForm" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="product_id">

                    <div class="mb-2">
                        <label>Product Name</label>
                        <input type="text" name="product_name" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Product Price</label>
                        <input type="number" name="product_price" class="form-control" required>
                    </div>

                    <div class="mb-2">
                        <label>Description</label>
                        <textarea name="product_description" class="form-control"></textarea>
                    </div>

                    <div class="mb-2">
                        <label>Product Images</label>
                        <input type="file" id="product_images" name="product_images[]" multiple class="form-control">
                    </div>
                </div>
                <div class="row mt-3" id="newImagePreview"></div>
                <div id="oldImages" class="modal-body row">

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Cancel
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

$(document).ready(function () {
    loadProducts();
});

function loadProducts() {
    $('#productTable').DataTable({
        destroy: true,
        ajax: {
            url: '/product-index',
            dataSrc: ''
        },
        columns: [
            { data: 'product_name' },
            { data: 'product_price' },
            {
                data: 'product_images',
                render: function (data) {
                    let html = '';
                    if (data) {
                        data.forEach(img => {
                            html += `<img src="/products/${img}" width="40" class="me-1 rounded">`;
                        });
                    }
                    return html;
                }
            },
            {
                data: 'id',
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-warning me-1"
                            onclick="editProduct(${id})">
                            Edit
                        </button>
                        <button class="btn btn-sm btn-danger"
                            onclick="deleteProduct(${id})">
                            Delete
                        </button>
                    `;
                }
            }
        ]
    });
}

$('#product_images').on('change', function () {

    $('#newImagePreview').html('');

    let files = this.files;

    for (let i = 0; i < files.length; i++) {
        let imgURL = URL.createObjectURL(files[i]);
        let fileName = files[i].name.replace(/'/g, "\\'");

        $('#newImagePreview').append(`
            <div class="col-md-3 mb-2 text-center">
                <img src="${imgURL}" class="img-fluid rounded">
                <button type="button" class="btn btn-sm btn-danger mt-1"
                        onclick="removeImage(null, '${fileName}', this)">
                    Remove
                </button>
            </div>
        `);
    }
});


function editProduct(id) {
    $.get('/product-edit/' + id, function (data) {

        $('#product_id').val(data.id);
        $('input[name="product_name"]').val(data.product_name);
        $('input[name="product_price"]').val(data.product_price);
        $('textarea[name="product_description"]').val(data.product_description);

        $('#oldImages').html('');

        if (data.product_images) {
            data.product_images.forEach((img) => {
                let imgName = img.replace(/'/g, "\\'");
                $('#oldImages').append(`
                    <div class="col-md-3 text-center mb-2">
                        <img src="/products/${img}" class="img-fluid rounded">
                        <button type="button" class="btn btn-sm btn-danger mt-1"
                                onclick="removeImage(${data.id}, '${imgName}', this)">
                            Remove
                        </button>
                    </div>
                `);
            });
        }

        $('#productModal').modal('show');
    });
}

function removeImage(productId, imageName, btn) {

    if (!confirm('Remove this image?')) return;

    if (!productId) {
        $(btn).closest('.col-md-3').remove();
        return;
    }

    $.ajax({
        url: '/products-image-remove',
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content'),
            product_id: productId,
            image: imageName
        },
        success: function () {
            $(btn).closest('.col-md-3').remove();
        },
        error: function () {
            alert('Failed to remove image.');
        }
    });
}



$('#productForm').submit(function (e) {
    e.preventDefault();

    let id = $('#product_id').val();
    let url = id ? '/product-update/' + id : '/products-store';

    let formData = new FormData(this);

    $.ajax({
        url: url,
        type: 'POST',
        data: formData,
        processData: false,
        contentType: false,
        success: function () {
            $('#productForm')[0].reset();
            $('#product_id').val('');
            $('#productModal').modal('hide');
            $('#productTable').DataTable().ajax.reload();
        }
    });
});


function deleteProduct(id) {
    if (!confirm('Are you sure you want to delete this product?')) return;

    $.ajax({
        url: '/products-delete/' + id,
        type: 'DELETE',
        success: function () {
            $('#productTable').DataTable().ajax.reload();
        }
    });
}
</script>

</body>
</html>
