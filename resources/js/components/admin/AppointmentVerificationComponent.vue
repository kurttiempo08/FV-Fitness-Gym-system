<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Appointment Verification</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>

                    <div class="card-body">
                       <div class="row">
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Appointment Date</label>
                                            <input type="date" v-model="header.name" class="form-control" disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Appointment Date</label>
                                            <input type="date" v-model="header.appointment_date" class="form-control" disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Status</label>
                                            <input type="text" v-model="header.status" class="form-control" disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Reference</label>
                                            <input type="text" v-model="header.reference_no" class="form-control" disabled/>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <button type="button" @click="verify()" class="btn btn-md btn-success"><i class="fa fa-check"></i> <b>VERIFY</b></button>
                                        <button type="button" @click="not_found()" class="btn btn-md btn-danger"><i class="fa fa-ban"></i> <b>REFERENCE NOT FOUND</b></button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 table-height">
                                    <table
                                        class="table table-hover table-striped dave-table"
                                    >
                                        <thead class="dave-thead">
                                            <tr>
                                                <th style="text-align:center;">Appointment #</th>
                                                <th style="text-align:center;">Appointment Date</th>
                                                <th style="text-align:center;">Client name</th>
                                                <th style="text-align:center;">Status</th>
                                                <th style="text-align:center;">Reference #</th>
                                                <th style="text-align:center;">Package Price</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr
                                                v-for="item in filteredBlogs"
                                                v-on:click="rowClick(item)"
                                            >
                                                <td style="text-align:center;">
                                                    {{ item.appointment_number }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.appointment_date }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.name }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.status }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.reference_no }}
                                                </td>
                                                <td style="text-align:right;">
                                                    {{ item.package_price }}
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
        data(){
            return{
                rows: [],
                search: "",
                header: {
                    appointment_id : "",
                    appointment_date: "",
                    status: "",
                    reference_no: "",
                    package: "",
                    package_idlink: "",
                    name: "",
                }
            }
        },
        mounted() {
           this.getData();
        },
        methods:{
            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");            
        },
            clearButton(){
                this.header = {
                    appointment_id : "",
                    appointment_date: this.$root.formatDate(new Date()),
                    status: "PENDING",
                    reference_no: "",
                    package: "",
                    package_idlink: "",
                    name: "",
                }
            },
            getData(){
                axios
                .get("api/get_appointment_verify")
                .then(response =>{
                    this.rows = response.data;
                    console.log(this.rows);
                })
                .catch(function(error){
                    console.log(error);
                })
            },

            not_found(){
                if(!this.header.appointment_id){
                      toast.fire({
                                    icon: "warning",
                                    title: "Please choose an appointment first."
                                });
                }
                else{
                    var data = Object.assign({}, this.header);
                    this.$Progress.start();
                        axios
                            .post("api/not_found_appointment", data)
                            .then(response => {
                                if (response.data.success) {
                                    if (response.data.id) {
                                        this.header.appointment_id  = response.data.id;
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
                                this.clearButton();
                                this.getData()
                            })
                            .catch(function(error) {
                                console.log(error);
                            });
                }
            },

            verify(){
                if(!this.header.appointment_id){
                      toast.fire({
                                    icon: "warning",
                                    title: "Please choose an appointment first."
                                });
                }
                else{
                    var data = Object.assign({}, this.header);
                    this.$Progress.start();
                        axios
                            .post("api/verify_appointment", data)
                            .then(response => {
                                if (response.data.success) {
                                    if (response.data.id) {
                                        this.header.appointment_id  = response.data.id;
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
                                this.clearButton();
                                this.getData();
                            })
                            .catch(function(error) {
                                console.log(error);
                            });
                }
            },
        },
        computed: {
            filteredBlogs() {
                return this.rows.filter(item => {
                    return this.search
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                                item.name.toLowerCase().includes(v) ||
                                item.appointment_number.toLowerCase().includes(v) ||
                                item.reference_no.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
