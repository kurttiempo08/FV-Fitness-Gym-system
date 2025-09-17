<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>USER LIST</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                            <div class="row">
                                    <div class="col-md-5">
                                        <form @submit.prevent="save()">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Name</label>
                                                        <input type="text" v-model="header.name" class="form-control" required/>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Email</label>
                                                        <input type="text" v-model="header.email" class="form-control" required/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Type of user</label>
                                                        <select class="form-control" v-model="header.role_id" required>
                                                            <option value="0" selected>CLIENT</option>
                                                            <option value="2">INSTRUCTOR</option>
                                                            <option value="1">ADMINISTRATOR</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>Type of membership</label>
                                                        <select class="form-control" v-model="header.type">
                                                            <option value="MEMBER">MEMBER</option>
                                                            <option value="SSCM">STUDENT/SENIOR CITIZEN MEMBER</option>
                                                            <option value="SSCNM">STUDENT/SENIOR CITIZEN NON-MEMBER</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 text-right">
                                                    <button type="button" class="btn btn-md btn-primary" @click="clearButton()"><i class="fa fa-eraser"></i> <b>CLEAR</b></button>
                                                    <button type="submit" class="btn btn-md btn-success"><i class="fa fa-save"></i> <b>SAVE</b></button>
                                                    <button type="button" class="btn btn-md btn-danger" @click="deleteUser()"><i class="fa fa-trash"></i> <b>DELETE</b></button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                            <div class="col-md-7 table-height">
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
                                                <th style="text-align:left;">Name</th>
                                                <th style="text-align:left;">Email</th>
                                                <th style="text-align:center;">Member status</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr
                                                v-for="item in filteredBlogs"
                                                v-on:click="rowClick(item)"
                                            >   
                                                <td style="text-align:left;">
                                                    {{ item.name }}
                                                </td>
                                                <td style="text-align:left;">
                                                    {{ item.email }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.membership_status }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    export default {
        data() {
            return {
                rows: [],
                search: "",
                header: {
                    id : "",
                    name: "",
                    email : "",
                    role_id : "",
                    type: ""
                }
            };
        },

        mounted() {
            this.getData();
        },
        
        methods:{
            
            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");
            console.log(this.header);
        },
            
            getData() {
            axios
                .get("api/get_users_status")
                .then(response => {
                    this.rows = response.data;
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
                        .post("api/save_users", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.id  = response.data.id;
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
                            this.getData();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            },

            deleteUser() {
            if (!this.header.id ) {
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
                        .delete(`api/delete_users/${this.header.id }`)
                        .then(response => {
                            if (response.data.success) {
                                this.getData();
                                this.clearButton();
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
                        name: "",
                        email : "",
                        role_id : "",
                        type: ""
                    }
                }
        },
        computed: {
            filteredBlogs() {
                return this.rows.filter(item => {
                    return this.search
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                                item.email.toLowerCase().includes(v) ||
                                item.name.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
