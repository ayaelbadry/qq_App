<?php
/// This file is for creating a new product. It includes a form with fields for product details
// and dynamic fields based on the selected category type (AC or Water Filter).
// It also has a modal for creating a new category without leaving the page.
// here we open the output buffer to capture the HTML content of this view and then include it in the admin layout.
ob_start();
?>
<h2>Create Product</h2>

<form action="<?= BASE_URL ?>admin/products/store" method="POST" enctype="multipart/form-data">

    <input type="text" name="name" placeholder="Name"><br>
    <input type="number" name="price" placeholder="Price"><br>
    <input type="number" name="inStock" placeholder="Stock"><br>
    <input type="text" name="brand" placeholder="Brand"><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="hidden" name="type" id="productType"> <br>

    <input type="file" name="images[]" multiple><br>

    <select name="category_id" id="categorySelect">
        <option value="">Select Category</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>" data-type="<?= $cat['type'] ?>">
                <?= $cat['name'] ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br>
    <br>
    <div id="categoryModal"
        style="display:none; background:#00000080; position:fixed; top:0; left:0; width:100%; height:100%; align-items:center; justify-content:center; z-index: 9999;">

        <div style="background:white; padding:20px; width:300px; margin:100px auto;">
            <h4>Create Category</h4>
            <label>Category Name</label>
            <input type="text" id="newCategoryName">
            <br><br>

            <select id="newCategoryType">
                <option value="ac">AC</option>
                <option value="water_filter">Water Filter</option>
            </select>

            <br><br>

            <button type="button" onclick="storeCategory(event)">Save</button>
            <button type="button" onclick="closeModal()">Cancel</button>
            <p id="categoryMsg" style="color:red; display:none;">must add category first</p>
        </div>


    </div>


    <div id="acFields" style="display:none;">
        <input type="text" name="horsepower" placeholder="Horsepower"><br>
        <input type="text" name="energy_rating" placeholder="Energy Rating"><br>
    </div>

    <div id="filterFields" style="display:none;">
        <input type="text" name="number_of_stages" placeholder="Stages"><br>
    </div>

    <button type="submit" class="store_product">Save</button>
</form>
<button type="button" onclick="openModal()"><i class="fa-solid fa-plus"></i> Add New Category</button>
<script>
    function openModal() {
        document.getElementById('categoryModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('categoryModal').style.display = 'none';

        // reset form fields
        document.getElementById('newCategoryName').value = "";
        document.getElementById('categoryMsg').style.display = 'none';

        // reset category select to default (Select Category)
        // if you want to keep the last selected category instead of resetting to default, you can comment out the next line
        categorySelect.selectedIndex = 0;

        // hide dynamic fields since no category is selected
        toggleFields('');
    }

    const categorySelect = document.getElementById('categorySelect');
    const acFields = document.getElementById('acFields');
    const filterFields = document.getElementById('filterFields');
    const productType = document.getElementById('productType');

    function toggleFields(type) {
        productType.value = type || '';
        acFields.style.display = (type === 'ac') ? 'block' : 'none';
        filterFields.style.display = (type === 'water_filter') ? 'block' : 'none';
    }

    categorySelect.addEventListener('change', function () {
        let selected = this.options[this.selectedIndex];
        let type = selected.getAttribute('data-type');
        toggleFields(type);
    });

    function storeCategory(event) {
        const saveBtn = event.target;
        let name = document.getElementById('newCategoryName').value;
        let type = document.getElementById('newCategoryType').value;
        let msgElement = document.getElementById('categoryMsg');

        if (!name) {
            msgElement.innerText = "Please enter a category name";
            msgElement.style.display = 'block';
            return;
        }

        saveBtn.disabled = true;
        saveBtn.innerText = "Saving...";
        msgElement.style.display = 'none'; // hide error message on new attempt

        fetch("/cool-air-native/admin/categories/store", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify({ name: name, type: type })
        })
            .then(response => {
                // convert response to JSON and also keep track of the HTTP status code
                return response.json().then(data => ({ status: response.ok, body: data }));
            })
            .then(res => {
                if (!res.status) {
                    // if the response status is not OK, we consider it an error and show the message from the response body
                    throw new Error(res.body.message || "This category already exists!");
                }

                // in success case, we add the new category to the select dropdown and select it, 
                // then toggle the fields based on its type
                let data = res.body;
                let option = new Option(data.name, data.id);
                option.setAttribute('data-type', data.type);
                categorySelect.add(option);
                categorySelect.value = data.id;

                toggleFields(data.type);
                closeModal(); // if the category is created successfully, we close the modal
            })
            .catch(err => {
                // failure case, we show the error message inside the modal without closing it,
                //  so the user can see what went wrong and try again
                // iside modal we display the message to user 
                msgElement.innerText = err.message;
                msgElement.style.display = 'block';
                msgElement.style.color = 'red';
            })
            .finally(() => {
                saveBtn.disabled = false;
                saveBtn.innerText = "Save";
            });
    }
</script>