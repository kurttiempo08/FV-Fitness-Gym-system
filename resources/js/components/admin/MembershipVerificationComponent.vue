<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Membership Verification</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <form @submit.prevent="save()">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Member Fullname</label>
                                                <input type="text" v-model="header.member_name" class="form-control"  disabled/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Payment Date</label>
                                                <input type="date" v-model="header.payment_date" class="form-control" disabled/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group" >
                                                <label>Membership Status</label>
                                                <input type="text" v-model="header.membership_status" class="form-control" disabled/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group" >
                                                <label>Membership fee</label>
                                                <input type="text" v-model="header.price" class="form-control text-right" disabled/>
                                            </div>
                                        </div>
                                         <div class="col-md-6">
                                            <div class="form-group" >
                                                <label>Receipt #</label>
                                                <input type="text" v-model="header.receipt" class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12 text-right">
                                            <button class="btn btn-success btn-md"><i class="fa fa-edit"></i> <b>VERIFY</b></button>
                                            <button type="button" @click="not_found_ref()" class="btn btn-danger btn-md"><i class="fa fa-ban"></i> <b>REFERENCE NOT FOUND</b></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div class="col-md-6">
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
                                                            <th style="text-align:center;">Member name</th>
                                                            <th style="text-align:center;">Payment Date</th>
                                                            <th style="text-align:center;">Receipt #</th>
                                                            <th style="text-align:center;">Remarks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="dave-tbody modal-tbody">
                                                        <tr
                                                            v-for="item in filteredBlogs"
                                                            v-on:click="rowClick(item)"
                                                        >   
                                                            <td style="text-align:center;">
                                                                {{ item.member_name }}
                                                            </td>
                                                            <td style="text-align:center;">
                                                                {{ item.payment_date }}
                                                            </td>
                                                            <td style="text-align:center;">
                                                                {{ item.receipt }}
                                                            </td>
                                                            <td style="text-align:center;">
                                                                {{ item.remarks }}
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
    </div>
    </div>
</template>

<script>
import { get } from 'http';

    export default {
        data(){
            return{
                rows: [],
                search: "",
                header: {
                    member_id: "",
                    member_name: "",
                    user_id: "",
                    status: "",
                    receipt: "",
                    payment_date: "",
                    price: "",
                    member_type: "",
                    registered_date: "",
                    expiry_date: "",
                }
            }
        },
        mounted() {
            this.getData();
        },
        methods: {
            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");
            console.log(this.header);
        },

            getData(){
                axios
                .get("api/get_verification")
                .then(response =>{
                    this.rows = response.data;
                    console.log(this.rows);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },
            

            save(){
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/verify", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.member_id   = response.data.id;
                                }
                                toast.fire({
                                    icon: "success",
                                    title: response.data.message
                                });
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

            not_found_ref(){
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/not_found_ref", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.member_id   = response.data.id;
                                }
                                toast.fire({
                                    icon: "success",
                                    title: response.data.message
                                });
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

            clearButton(){
                this.header = {
                    member_id: "",
                    member_name: "",
                    user_id: "",
                    status: "",
                    receipt: "",
                    payment_date: "",
                    price: "",
                    member_type: "",
                    registered_date: "",
                    expiry_date: "",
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
                                item.member_name.toLowerCase().includes(v) ||
                                item.member_type.toLowerCase().includes(v) ||
                                item.receipt.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
