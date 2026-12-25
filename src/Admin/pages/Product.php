
<div class="container-fluid p-2" style="background-color: snow;">
    <div class="">
        <div>
            <div class="d-flex justify-content-between">
                <h3>Products</h3>
                <div class="btn btn-primary">
                    <a href="" class="nav-link">+ Add product</a>
                </div>
            </div>
            <div>
                <div class="d-flex justify-content-start">
                    <h6 class="p-3"><a href="" class="nav-link">Pruducts</a></h6>
                    <h6 class="p-3"><a href="" class="nav-link">Categories</a></h6>
                    <h6 class="p-3"><a href="" class="nav-link">Units</a></h6>
                </div>
            </div>
            <div class="card bg-white p-3">
                <div>
                    <div class="d-flex justify-content-between">
                        <input type="text" name="" id="" class="form-control" placeholder="Search by product">
                        <select name="" id="" class="form-select" style="width: 400px; margin-left: 10px;">
                            <option value="">All Catagories</option>
                        </select>
                        <select name="" id="" class="form-select" style="width: 400px; margin-left: 10px" >
                            <option value="">All Stock</option>
                        </select>
                        <button type="button" class="btn btn-outline-success" style="margin-left: 10px; color: black;">Export</button>
                    </div>
                </div>
                <div class="table-responsive pt-2">
                    <table class="table table-hover">
                        <thead class="table-success">
                            <tr>
                                <th>Product</th>
                                <th>Code</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="pruducts">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>