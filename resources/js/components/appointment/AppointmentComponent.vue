<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header" style="background:rgb(52 58 64);color:white;">
                                    <h4 class="modal-title" id="myLargeModalLabel"><b> <i class="fa fa-search"></i> Package List</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="col-md-12 table-height">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input
                                                    v-model="searchpackage"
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
                                                <th style="text-align:center;">Price</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr data-dismiss="modal" aria-label="Close"
                                                v-for="item in filteredPackages"
                                                v-on:click="packageClick(item)"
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

                    <div class="modal fade bd-example-modal-lg1" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header" style="background:rgb(52 58 64);color:white;">
                                    <h4 class="modal-title" id="myLargeModalLabel"><b> <i class="fa fa-search"></i> Instructor List</b></h4>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="col-md-12 table-height">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <input
                                                    v-model="searchinstructor"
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
                                                <th style="text-align:left;">Instructor Name</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dave-tbody modal-tbody">
                                            <tr data-dismiss="modal" aria-label="Close"
                                                v-for="item in filteredInstructor"
                                                v-on:click="instructorClick(item)"
                                            >   
                                                <td style="text-align:left;">
                                                    {{ item.name }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                </div>
                            </div>
                        </div>
                    </div>


                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Set Appointment</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card bg-gradient-danger">
                                    <div class="card-header">
                                        <h3 class="card-title"><b>Attention!</b></h3>
                                    </div>
                                    <!-- /.card-header -->
                                    <div class="card-body">
                                        <h5><b>To our valued clients!</b></h5>
                                        <h6> Once the booking is already paid cancellation of booking is not allowed.</h6>
                                    </div>
                                </div>
                            </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <form @submit.prevent="save()">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Set Date</label>
                                        <input type="date" v-model="header.appointment_date" class="form-control" :disabled="hide.disabled" required/>
                                    </div>
                                </div>
                                <!-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <input type="text" v-model="header.status" class="form-control" disabled/>
                                    </div>
                                </div> -->
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Time</label>
                                        <select v-model="header.time" class="form-control" required>
                                            <option value="7:00AM - 8:00AM">7:00AM - 8:00AM</option>
                                            <option value="8:00AM - 12:00PM">8:00AM - 12:00PM</option>
                                            <option value="1:00PM - 3:00PM">1:00PM - 3:00PM</option>
                                            <option value="3:00PM - 6:00PM">3:00PM - 6:00PM</option>
                                            <option value="6:00PM - 8:00PM">6:00PM - 8:00PM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="input-group col-md-6">
                                    <input type="text" class="form-control" v-model="header.package" placeholder="Select package to book" aria-label="Select package to book" aria-describedby="basic-addon2" disabled>
                                    <div class="input-group-append">
                                        <button :disabled="hide.disabled" class="btn btn-primary" type="button" data-toggle="modal" data-target=".bd-example-modal-lg"><b><i class="fa fa-search"></i> SEARCH PACKAGE</b></button>
                                    </div>
                                </div>
                                <div class="input-group col-md-6">
                                    <input type="text" class="form-control" v-model="header.name" placeholder="Select instructor" aria-label="Select package to book" aria-describedby="basic-addon2" disabled>
                                    <div class="input-group-append">
                                        <button :disabled="hide.disabled" class="btn btn-primary" type="button" data-toggle="modal" data-target=".bd-example-modal-lg1"><b><i class="fa fa-search"></i> SEARCH INSTRUCTOR</b></button>
                                    </div>
                                </div>
                            </div><br>
                            <div class="row">
                                <div class="col-md-3">
                                    <!-- <div class="form-group">
                                        <label>Reference</label>
                                        <input type="text" v-model="header.reference_no" class="form-control" :disabled="hide.disabled" required/>
                                    </div> -->
                                    <div class="card bg-gradient-primary">
                                        <div class="card-header">
                                            <h3 class="card-title"><b>AVAILABLE SLOTS</b></h3>
                                            <div class="card-tools">
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-5">
                                                    <h5><b><i class="fa fa-calendar"></i> {{this.slot_display}}</b></h5>
                                                </div>
                                                <div class="col-md-7">
                                                    <button type="button" :disabled="hide.disabled" @click="getSlot()" class="btn btn-primary btn-md"><b><i class="fa fa-check"></i> Check choosen date availability of slot/s</b></button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <button @click="verification()" class="btn btn-md btn-primary" type="button" v-if="hide.reference"><b>Send Gcash reference #</b></button> -->
                                </div>
                                <!-- <div class="col-md-6 text-center">
                                    <h6><b>SCAN AND PAY</b></h6>
                                    <img src="img/gcash.jpg">
                                </div> -->
                            </div><br>
                            <div class="row">
                                <div class="col-md-12 text-right">
                                        <button class="btn btn-primary" @click="clearButton()" type="button" bold>
                                                <i class="fa fa-eraser" aria-hidden="true"></i>
                                                    <b>CLEAR</b>
                                            </button>
                                            <button class="btn btn-success" type="submit" :disabled="hide.disabled" bold>
                                                <i class="fa fa-book" aria-hidden="true"></i>
                                                    <b>BOOK APPOINTMENT</b>
                                            </button>
                                            <button
                                                @click="cancel()"
                                                class="btn btn-danger"
                                                type="button"
                                                bold
                                                :disabled="hide.disabled"
                                            >
                                                <i
                                                    class="fa fa-trash"
                                                    aria-hidden="true"
                                                ></i>
                                                <b>CANCEL</b>
                                            </button>
                                        </div>
                                    </div>
                            </form>
                        </div>
                        </div>  
                    </div>
                </div>
            </div> 
        </div>
    </div>
</template>

<script>
import { type } from 'os';

    export default {
            data() {
            return {
                slots_available : 10,
                slot_display: 0,
                dates: [],
                packages: [],
                instructors: [],
                rows: [],
                id:[],
                role:[],
                type:[],
                search: "",
                searchpackage: "",
                searchinstructor: "",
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
                    status: "",
                    reference_no: "",
                    package: "",
                    time: "7:00AM - 8:00AM",
                    package_idlink: "",
                    instructor_id: "",
                    name: ""
                }
            };
        },

        mounted() {
            this.getData();
            // this.getPackage();
            this.getSlot();
            this.getInstructor();
            this.getRole();
        },

        methods:{
            getRole(){
                axios
                .get("api/get_role")
                .then(response =>{
                    this.role = response.data[0].membership_status;
                    this.type = response.data[0].member_type;
                    console.log(this.role,this.type);
                    this.getPackage(this.role,this.type);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },
            getPackage(role,type) {
            if(!role){
                axios
                        .get("api/get_non_member")
                        .then(response => {
                            this.packages = response.data;
                            console.log(response.data);
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            }
            else{
                    axios
                    .get("api/get_package/" + role + "/" + type)
                    .then(response => {
                            this.packages = response.data;
                    })
                    .catch(function(error) {
                        console.log(error);
                    });
                }
            },

            getSlot() {
                axios
                .get("api/get_slot/" + this.header.appointment_date +"/"+ this.header.time)
                .then(response => {
                    this.dates = response.data[0].slots;
                    
                    this.slots_available = parseFloat(this.slots_available) - parseFloat(this.dates);
                    this.slot_display = this.slots_available;
                    console.log(this.slots_available);
                })
                .catch(function(error) {
                    console.log(error);
                });
                this.slots_available = 10;
            },

            getInstructor() {
            axios
                .get("api/get_instructors")
                .then(response => {
                    this.instructors = response.data;
                    console.log(this.instructors);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            instructorClick: function(row) {
            this.instructor = Object.assign({}, row);
            this.$emit("instructorClick", row);
            $("#FUELListModal").modal("hide");
            console.log(this.instructor);
            this.header.instructor_id = this.instructor.id;
            this.header.name = this.instructor.name;
        },

            packageClick: function(row) {
            this.package = Object.assign({}, row);
            this.$emit("packageClick", row);
            $("#FUELListModal").modal("hide");
            this.header.package_idlink = this.package.package_id;
            this.header.package = this.package.package_name;
            console.log(this.header.package_idlink);
        },

            rowClick: function(row) {
            this.header = Object.assign({}, row);
            this.$emit("rowClick", row);
            $("#FUELListModal").modal("hide");
            console.log(this.header);
            if(this.header.status == "PENDING"){
                this.hide.reference = true;
                this.hide.disabled = true;
            }
            else if(this.header.status == "REF NOT FOUND"){
                this.header.status = "PENDING"
                this.hide.reference = false;
                this.hide.disabled = false;
            }
            else if(this.header.status == "VERIFIED"){
                this.hide.reference = true;
                this.hide.disabled = true;
            }
            else{
                this.hide.reference = false;
                this.hide.disabled = false;
            }
            
        },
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
                    time: "7:00AM - 8:00AM",
                    package_idlink: "",
                    instructor_id: ""
                };
                this.getSlot();
            },

          

            getData() {
            axios
                .get("api/appointment_get")
                .then(response => {
                    this.rows = response.data;
                })
                .catch(function(error) {
                    console.log(error);
                });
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
                if(!this.header.package_idlink){
                    toast.fire({
                            icon: "warning",
                            title: "Please choose package first."
                        });
                }
                else if(this.slot_display <= 0){
                    toast.fire({
                            icon: "warning",
                            title: "This date is fully booked."
                        });
                }
                else{
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/appointment_save", data)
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
                return this.rows.filter(item => {
                    return this.search
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                                item.appointment_date.toLowerCase().includes(v)
                        );
                });
            },
            filteredPackages() {
                return this.packages.filter(item => {
                    return this.searchpackage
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
            filteredInstructor() {
                return this.instructors.filter(item => {
                    return this.searchinstructor
                        .toLowerCase()
                        .split(" ")
                        .every(
                            v =>
                            item.name.toLowerCase().includes(v)
                        );
                });
            },
        }
    }
</script>
