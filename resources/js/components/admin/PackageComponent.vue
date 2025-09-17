<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Package List</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12 table-height">
                                <div class="row">
                                    <div class="col-md-12">
                                        <input
                                            v-model="search"
                                            type="text"
                                            name="search"
                                            placeholder="Search here..."
                                            class="form-control"
                                        />
                                    </div>
                                </div>
                                <table
                                        class="table table-hover table-striped dave-table"
                                    >
                                        <thead class="dave-thead">
                                            <tr>
                                                <th style="text-align:center;">Package Name</th>
                                                <th style="text-align:center;">Package Description</th>
                                                <th style="text-align:center;">Type</th>
                                                <th style="text-align:center;">Category</th>
                                                <th style="text-align:center;">Price</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr
                                                v-for="item in filteredBlogs"
                                                v-on:click="rowClick(item)"
                                            >   
                                                <td style="text-align:center;">
                                                    {{ item.package_name }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.package_desc }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.type }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.member_type }}
                                                </td>
                                                <td style="text-align:right;">
                                                    {{ item.package_price }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                        <form @submit.prevent="save()">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Package name</label>
                                        <input type="text" v-model="header.package_name" class="form-control" required/>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Package Description</label>
                                        <select v-model="header.package_desc" class="form-control" required>
                                            <option value="MONTHLY">MONTHLY</option>
                                            <option value="SESSION">SESSION</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Package Type</label>
                                        <select v-model="header.type" class="form-control" required>
                                            <option value="MEMBER">MEMBER</option>
                                            <option value="NON-MEMBER">NON-MEMBER</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select v-model="header.member_type" class="form-control" required>
                                            <option value="STUDENT/SENIOR">STUDENT/SENIOR</option>
                                            <option value="REGULAR">REGULAR</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Package Price</label>
                                        <input type="text" v-model="header.package_price" class="form-control text-right" required/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <button type="button" class="btn btn-md btn-primary" @click="clearButton()"><i class="fa fa-eraser"></i> <b>CLEAR</b></button>
                                    <button class="btn btn-md btn-success"><b><i class="fa fa-save"></i> SAVE</b></button>
                                    <button type="button" class="btn btn-md btn-danger" @click="deletePackage()"><i class="fa fa-trash"></i> <b>DELETE</b></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data(){
            return{
                search: "",
                packages: [],
                header: {
                    package_id: "",
                    package_name: "",
                    package_desc: "",
                    package_price: "0.00",
                    member_type: ""
                }
            };
        },
        mounted() {
            console.log('Component mounted.')
            this.getPackage();
        },
        methods:{

            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");
            console.log(this.header);
        },

            getPackage() {
            axios
                .get("api/get_packages")
                .then(response => {
                    this.packages = response.data;
                    console.log(response);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            save(){
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/save_package", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.package_id  = response.data.id;
                                }
                                toast.fire({
                                    icon: "success",
                                    title: response.data.message
                                });
                                this.formHeader = {};
                            } else {
                                toast.fire({
                                    icon: "warning",
                                    title: response.data.message
                                });
                            }
                            this.$Progress.finish();
                            this.getPackage();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            
            },

            deletePackage() {
            if (!this.header.package_id ) {
                return toast.fire({
                    icon: "warning",
                    title: "Please select a record to continue."
                });
            }
            swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then(result => {
                if (result.value) {
                    this.$Progress.start();
                    axios
                        .delete(`api/delete_package/${this.header.package_id }`)
                        .then(response => {
                            if (response.data.success) {
                                swal.fire(
                                    "Deleted!",
                                    response.data.message,
                                    "success"
                                );
                            } else {
                                swal.fire(
                                    "Warning!",
                                    response.data.message,
                                    "warning"
                                );
                            }
                            this.$Progress.finish();
                            this.getPackage();
                            this.clearButton();
                        })
                        .catch(err => {
                            console.log(err);
                        });
                } else {
                    swal.fire(
                        "Information!",
                        "Deletion is cancelled.",
                        "warning"
                    );
                }
            });
        },
            clearButton(){
                    this.header = {
                        package_id: "",
                        package_name: "",
                        package_desc: "",
                        package_price: "0.00",
                        member_type: ""
                    }
                }
        },
        computed: {
            filteredBlogs() {
                return this.packages.filter(item => {
                    return this.search
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                                item.package_name.toLowerCase().includes(v) ||
                                item.type.toLowerCase().includes(v) ||
                                item.package_desc.toLowerCase().includes(v)
                        );
                });
            },
            
        }
    }
</script>
