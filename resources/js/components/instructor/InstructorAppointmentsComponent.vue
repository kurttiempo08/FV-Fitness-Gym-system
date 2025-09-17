<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Appointments</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                        <div class="col-md-5">
                            <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Set Date</label>
                                    <input type="date" v-model="header.appointment_date" class="form-control"/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label style="color:white;">asd</label>
                                <div class="form-group">
                                    <button @click="getData()" class="btn btn-md btn-success"><i class="fa fa-calendar"></i> <b>Check Appointments</b></button>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Client</label>
                                    <input type="text" v-model="header.name" class="form-control" disabled/>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Appointment #</label>
                                    <input type="text" v-model="header.appointment_number" class="form-control" disabled/>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                             <div class="col-md-12 text-right">
                                   
                                    <!-- <button class="btn btn-primary" @click="clearButton()" type="button" bold>
                                            <i class="fa fa-eraser" aria-hidden="true"></i>
                                                <b>CLEAR</b>
                                        </button>
                                        <button class="btn btn-success" type="button" v-if="hide.for_payment" @click="save()" bold>
                                            <i class="fa fa-coins" aria-hidden="true"></i>
                                                <b>FOR PAYMENT</b>
                                        </button>
                                        <button class="btn btn-success" type="button" v-if="hide.for_payment" @click="cancel()" bold>
                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                <b>CANCEL</b>
                                        </button>
                                        <button class="btn btn-success" type="button" v-if="hide.verified" @click="verified()" bold>
                                            <i class="fa fa-file" aria-hidden="true"></i>
                                                <b>VERIFIED</b>
                                        </button> -->
                                        <!-- <button
                                            @click="deleteAnalytics()"
                                            class="btn btn-danger"
                                            type="button"
                                            bold
                                        >
                                            <i
                                                class="fa fa-trash"
                                                aria-hidden="true"
                                            ></i>
                                            <b>DELETE</b>
                                        </button> -->
                                    </div>
                                </div>
                            </div>
                        <div class="col-md-7 table-height">
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                        <!-- <button @click="getData()" type="button" class="btn btn-sm btn-success"><b><i class="fa fa-filter"></i>&nbsp;PENDING</b></button>
                                        <button @click="getCancel()" type="button" class="btn btn-sm btn-success"><b><i class="fa fa-filter"></i>&nbsp;CANCELLED</b></button>
                                        <button @click="getForPayment()" type="button" class="btn btn-sm btn-success"><b><i class="fa fa-filter"></i>&nbsp;FOR PAYMENT</b></button>
                                        <button @click=" getForVerification()" type="button" class="btn btn-sm btn-success"><b><i class="fa fa-filter"></i>&nbsp;FOR VERIFICATION</b></button>
                                        <button @click="getVerified()" type="button" class="btn btn-sm btn-success"><b><i class="fa fa-filter"></i>&nbsp;VERIFIED</b></button> -->
                                    </div>
                                </div>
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
                                                <th style="text-align:left;">Appointment #</th>
                                                <th style="text-align:left;">Client Name</th>
                                                <th style="text-align:center;">Appointment Date</th>
                                                <th style="text-align:center;">Package Name</th>
                                                <th style="text-align:center;">Package Description</th>
                                                <th style="text-align:center;">Time</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr
                                                v-for="item in filteredBlogs"
                                                v-on:click="rowClick(item)"
                                            >   
                                                <td style="text-align:left;">
                                                    {{ item.appointment_number }}
                                                </td>
                                                <td style="text-align:left;">
                                                    {{ item.name }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.appointment_date }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.package_name }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.package_desc }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.time }}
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
                hide: {
                    verified: false,
                    for_payment: true,
                },
                data:{
                    for_payment : false,
                    paid : false
                },
                header: {
                    appointment_id : "",
                    appointment_date: this.$root.formatDate(new Date()),
                    status: "PENDING",
                    reference_no: ""
                }
            };
        },

        mounted() {
            this.getData();
        },

        methods:{

            getData() {
                this.hide = {
                    verified: false,
                    for_payment: true,
                }
            axios
                .get("api/checkPending_get/" + this.header.appointment_date)
                .then(response => {
                    this.rows = response.data;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getSlot() {
                console.log(this.header.appointment_date);
                axios
                .get("api/get_slot/" + this.header.appointment_date)
                .then(response => {
                    this.dates = response.data[0].slots;
                    
                    this.slots_available = parseFloat(this.dates);
                    this.slot_display = this.slots_available;
                    console.log(this.slots_available);
                })
                .catch(function(error) {
                    console.log(error);
                });
                this.slots_available = 20;
            },


            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");
        },
            clearButton() {
                this.header = {
                    appointment_id: "",
                    appointment_date: "",
                    status: "PENDING",
                };
                this.hide = {
                    for_payment : false,
                    paid : false
                }
            },
            getCancel() {
                this.hide = {
                    verified: false,
                    for_payment: false,
                }
            axios
                .get("api/cancel_get")
                .then(response => {
                    this.rows = response.data;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            

            getForPayment() {
                this.hide = {
                    verified: false,
                    for_payment: false,
                }
            axios
                .get("api/forpayment_get")
                .then(response => {
                    this.rows = response.data;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getForVerification() {
                this.hide = {
                    verified: true,
                    for_payment: false,
                }
            axios
                .get("api/forverification_get")
                .then(response => {
                    this.rows = response.data;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getVerified() {
                this.hide = {
                    verified: false,
                    for_payment: false,
                }
            axios
                .get("api/verified_get")
                .then(response => {
                    this.rows = response.data;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            cancel(){
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/cancel_save", data)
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
                            this.getData();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            },


            save(){
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/forpayment_save", data)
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
                            this.getData();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            },

            verified(){
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/verified_save", data)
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
                            this.getData();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            },
            deleteAnalytics() {
            if (!this.header.appointment_id ) {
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
                        .delete(`api/appointment_delete/${this.header.appointment_id }`)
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
        },
        computed: {
            filteredBlogs() {
                return this.rows.filter(item => {
                    return this.search
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                                item.appointment_number.toLowerCase().includes(v) ||
                                item.name.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
