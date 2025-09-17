<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Sales and Commission Report</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12 table-height">
                            <div class="row">
                                <div class="col-md-2">
                                    <label>Client Name</label>
                                    <input v-model="search" type="text" name="search" placeholder="Search Client" class="form-control"/>
                                </div>
                                <div class="col-md-2">
                                    <label>Appointment #</label>
                                    <input v-model="number" type="text" name="search" placeholder="Search Appointment #" class="form-control"/>
                                </div>
                                <div class="col-md-2">
                                    <label>Reference #</label>
                                    <input v-model="ref" type="text" name="search" placeholder="Search Reference #" class="form-control"/>
                                </div>
                                 <div class="col-md-2">
                                    <label>Package Name</label>
                                    <select v-model="searchpackage" class="form-control">
                                        <option value=""></option>
                                        <option v-for="item in packages" :value="item.package_name">{{item.package_name}}</option>
                                    </select>
                                 </div>
                                 <div class="col-md-2">
                                    <label>Description</label>
                                    <select v-model="searchdesc" class="form-control">
                                        <option value=""></option>
                                        <option v-for="item in desc" :value="item.package_desc">{{item.package_desc}}</option>
                                    </select>
                                 </div>
                                 <div class="col-md-2">
                                    <label>Time</label>
                                    <select v-model="times" class="form-control">
                                        <option value=""></option>
                                        <option v-for="item in time" :value="item.time">{{item.time}}</option>
                                    </select>
                                 </div>
                            </div><br>
                            <table
                                        class="table table-hover table-striped dave-table"
                                    >
                                        <thead class="dave-thead">
                                            <tr>
                                                <th style="text-align:center;">Name</th>
                                                <th style="text-align:center;">Appointment #</th>
                                                <th style="text-align:center;">Appointment Date</th>
                                                <th style="text-align:center;">Status</th>
                                                <th style="text-align:center;">Reference #</th>
                                                <th style="text-align:center;">Package Name</th>
                                                <th style="text-align:center;">Description</th>
                                                <th style="text-align:center;">Time</th>
                                                <th style="text-align:center;">Package Price</th>
                                                <th style="text-align:center;">Commission</th>
                                                <!-- <th style="text-align:center;">If cancelled (Reason)</th> -->
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr
                                                v-for="item in filteredBlogs"
                                            >
                                            <td style="text-align:center;">
                                                    {{ item.name }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.appointment_number }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.appointment_date }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.status }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.reference_no }}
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
                                                <td style="text-align:right;">
                                                    {{ item.package_price.toFixed(2) }}
                                                </td>
                                                <td style="text-align:right;">
                                                    {{ item.commission.toFixed(2) }}
                                                </td>
                                                <!-- <td style="text-align:left;">
                                                    {{ item.reason }}
                                                </td> -->
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <h4>Grandtotal: <b>Php{{this.sale}}</b></h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                    <h4>Commission: <b>Php{{this.commission}}</b></h4>
                                </div>
                            </div>
                            <!-- <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>If cancel (Reason for cancellation)</label>
                                        <textarea  v-model="header.reason" class="form-control"></textarea>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="row">
                                <div class="col-md-12 text-right">
                                    <button @click="save()" type="button" class="btn btn-md btn-success"><b><i class="fa fa-coins"></i> FOR PAYMENT</b></button>
                                    <button @click="cancel()" type="button" class="btn btn-md btn-danger"><b><i class="fa fa-ban"></i> CANCEL</b></button>
                                </div>
                            </div> -->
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
                slots_available : 20,
                slot_display: 0,
                commission: 0,
                sale: 0,
                dates: [],
                packages: [],
                desc: [],
                time: [],
                rows: [],
                sales: [],
                id:[],
                search: "",
                number: "",
                ref: "",
                times: "",
                searchpackage: "",
                searchdesc: "",
                hide:{
                    reference: false,
                    disabled: false
                },
                package: {
                    package_id: "",
                    package_name: ""
                },
                header: {
                    appointment_id : "",
                    appointment_date: this.$root.formatDate(new Date()),
                    status: "PENDING",
                    reference_no: "",
                    package: "",
                    package_idlink: "",
                    reason: ""
                }
            };
        },

        mounted() {
            this.getData();
            this.geSalesCom();
            this.getPackage();
            this.getDesc();
            this.getTime();
        },

        methods:{
       
            clearButton() {
                this.hide = {
                    reference: false,
                    disabled: false
                },
                this.package = {
                    package_id: "",
                    package_name: ""
                },
                this.header = {
                    appointment_id : "",
                    appointment_date: this.$root.formatDate(new Date()),
                    status: "PENDING",
                    reference_no: "",
                    package: "",
                    package_idlink: ""
                };
            },

            getPackage() {
            axios
                .get("api/get_packages")
                .then(response => {
                    this.packages = response.data;
                    console.log(this.packages);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getTime(){
                axios
                .get("api/time_get")
                .then(response => {
                    this.time = response.data;
                    console.log(this.packages);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getDesc() {
            axios
                .get("api/get_desc")
                .then(response => {
                    this.desc = response.data;
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getData() {
            axios
                .get("api/appointmentInstructorSalesReport_get")
                .then(response => {
                    this.rows = response.data;
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            geSalesCom() {
            axios
                .get("api/appointmentInstructorGrandReport_get")
                .then(response => {
                    this.sales = response.data;
                    this.sale = this.sales[0].grandtotal.toFixed(2);
                    this.commission = this.sales[0].total_commission.toFixed(2);
                    console.log(this.sales);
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
                    
                })
                .catch(function(error) {
                    console.log(error);
                });
                this.slots_available = 20;
            },

            verification(){
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/forverification_save", data)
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

            cancel(){
                if(!this.header.reason){
                    toast.fire({
                        icon: "warning",
                        title: "Please input reason to proceed."
                    });
                }
                else{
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
                }
            },


            save(){
                if(!this.header.appointment_id){
                    toast.fire({
                            icon: "warning",
                            title: "Please choose appointment first."
                        });
                }
                else{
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
                }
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
                if(this.search){
                    return this.rows.filter(item => {
                        return this.search
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.client_name.toLowerCase().includes(v)
                            );
                    });
                }
                else if(this.number){
                    return this.rows.filter(item => {
                        return this.number
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.appointment_number.toLowerCase().includes(v)
                            );
                    });
                }
                else if(this.ref){
                     return this.rows.filter(item => {
                        return this.ref
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.reference_no.toLowerCase().includes(v)
                            );
                    });
                }
                else if(this.searchdesc){
                     return this.rows.filter(item => {
                        return this.searchdesc
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.package_desc.toLowerCase().includes(v)
                            );
                    });
                }
                else if(this.searchpackage){
                    return this.rows.filter(item => {
                        return this.searchpackage
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.package_name.toLowerCase().includes(v)
                            );
                    });
                }
                else{
                    return this.rows.filter(item => {
                        return this.times
                            .toLowerCase()
                            .split(" ")
                            .every(
                                v =>
                                item.time.toLowerCase().includes(v)
                            );
                    });
                }
            },
            
        }
    }
</script>
