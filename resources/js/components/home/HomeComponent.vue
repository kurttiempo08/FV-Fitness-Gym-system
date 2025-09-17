<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Home</b>
                        </h3>
                        <div class="card-tools">
                            <!-- <router-link to="/for-payment" class="nav-link"  active-class="active" exact> -->
                            <a href="/for-payment">
                                <button style="margin-top: -5%;" type="button" class="btn btn-danger btn-sm" v-if="this.hidden">
                                    <b>Notifications</b> <span class="badge badge-light">{{this.notify}}</span>
                                </button>
                            </a>
                            <!-- </router-link> -->
                            <!-- <router-link to="/appointments-booked" class="nav-link"  active-class="active" exact> -->
                            <a href="/appointments-booked">
                                <button style="margin-top: -5%;" type="button" @click="read()" class="btn btn-secondary btn-sm" v-if="this.client_hidden">
                                    <b>Notifications</b> <span class="badge badge-light">{{this.client_notify}}</span>
                                </button>
                            </a>
                            <!-- </router-link> -->
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="row" v-if="this.hidden">
                <div class="col-md-3">
                    <div class="card bg-gradient-warning" >
                            <div class="card-header">
                                <h3 class="card-title"><b>Number of Members</b></h3>
                                <div class="card-tools">
                                </div>
                            </div>
                            <div class="card-body">
                                <h5><b><i class="fa fa-user"></i> {{this.members}}</b></h5>
                            </div>
                        </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-danger">
                            <div class="card-header">
                                <h3 class="card-title"><b>Number of Appointments</b></h3>
                                <div class="card-tools">
                                </div>
                            </div>
                            <div class="card-body">
                                <h5><b><i class="fa fa-edit"></i> {{this.appointments}}</b></h5>
                            </div>
                        </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-secondary">
                            <div class="card-header">
                                <h3 class="card-title"><b>Today Collections</b></h3>
                                <div class="card-tools">
                                </div>
                            </div>
                            <div class="card-body">
                                <h5><b><i class="fas fa-chart-line"></i> Php{{this.collections}}</b></h5>
                            </div>
                        </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-primary">
                            <div class="card-header">
                                <h3 class="card-title"><b>Monthly Collections</b></h3>
                                <div class="card-tools">
                                </div>
                            </div>
                            <div class="card-body">
                                <h5><b><i class="fas fa-chart-line"></i> Php{{this.monthly}}</b></h5>
                            </div>
                        </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card bg-gradient-primary">
                        <div class="card-header">
                            <h3 class="card-title"><b>Membership</b></h3>
                            <div class="card-tools">
                            <span class="badge badge-primary">For only Php {{this.price}}</span>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <h5><b>Perks of a member!</b></h5>
                            <p>- Free Trainor <br>- Php 700 per month for regular members<br>- Php 600 per month for student/senior citizen members
                            <br>- Php 90 per session for members <br>- Php 80 per session for student/senior citizen members</p>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer text-right">
                            <router-link to="/membership" class="nav-link"  active-class="active" exact>
                                <button class="btn btn-primary bg-gradient btn-md"><i class="fa fa-edit"></i> <b>Sign up</b></button>
                            </router-link>
                        </div>
                        <!-- /.card-footer -->
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card bg-gradient-success">
                        <div class="card-header">
                            <h3 class="card-title"><b>Non-member gym rates</b></h3>
                            <div class="card-tools">
                            </div>
                            <!-- /.card-tools -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                        <h5><b>Regular FV Gym rates</b></h5><br>
                            <p>- Php 900 per month<br>- Php 800 per month for student/senior citizen
                            <br>- Php 110 per session <br>- Php 100 per session for student/senior citizen</p>
                        </div
                        <!-- /.card-body -->
                        <div class="card-footer text-right">
                            <router-link to="/appointment" class="nav-link"  active-class="active" exact>
                                <button class="btn btn-success bg-gradient btn-md"><i class="fa fa-edit"></i> <b>Book an appointment</b></button>
                            </router-link>
                        </div>
                        <!-- /.card-footer -->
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
    export default {
        data(){
            return{
                members: [],
                appointments: [],
                collections: [],
                monthly:[],
                price: [],
                role: [],
                notify: [],
                client_notify: [],
                hidden: false,
                client_hidden: false,
                header: {
                    appointment_date: this.$root.formatDate(new Date())
                }
            }
        },
        mounted() {
            this.members = 0;
            this.appointments = 0;
            this.collections = 0.00;
            this.collections = this.collections.toFixed(2);
            this.price = 0.00;
            this.price = this.price.toFixed(2);
            this.getMemberNumber();
            this.gettotalAppointment();
            this.gettotalCollection();
            this.getFee();
            this.getRole();
            this.getmonthlytotalCollection();
            this.getPendingNotif();
            this.getClientNotif();
        },
        methods:{

            read(){
                console.log("test");
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/read", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.appointment_id  = response.data.id;
                                }
                                // toast.fire({
                                //     icon: "success",
                                //     title: response.data.message
                                // });
                                this.formHeader = {};
                            } 
                            // else {
                            //     toast.fire({
                            //         icon: "warning",
                            //         title: response.data.message
                            //     });
                            // }
                            this.$Progress.finish();
                            this.getData();
                            this.clearButton();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            },


            getClientNotif(){
                axios
                .get("api/get_client_notify")
                .then(response =>{
                    this.client_notify = response.data[0].client_notif;
                    
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getPendingNotif(){
                axios
                .get("api/get_notify")
                .then(response =>{
                    this.notify = response.data[0].notifications;
                    
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },
            getRole(){
                axios
                .get("api/get_role")
                .then(response =>{
                    this.role = response.data[0].role_id;
                    console.log(this.role);
                    if(this.role == "0"){
                        this.hidden = false;
                        this.client_hidden = true;
                    }
                    else{
                        this.hidden = true;
                    }
                    console.log(this.hidden);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            getFee(){
                axios
                .get("api/get_fee")
                .then(response =>{
                    this.price = response.data[0].price;
                    this.price = this.price.toFixed(2);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },
            getMemberNumber(){
                axios
                .get("api/number_member")
                .then(response=>{
                    this.members = response.data[0].total_member;
                    // console.log(this.members);
                })
                .catch(function(error){
                    console.log(error);
                })
            },
            gettotalAppointment(){
                axios
                .get("api/number_appointment")
                .then(response=>{
                    this.appointments = response.data[0].total_appointment;
                    // console.log(this.appointments);
                })
                .catch(function(error){
                    console.log(error);
                })
            },
            gettotalCollection(){
                axios
                .get("api/number_collection")
                .then(response=>{
                    if(response.data.data[0].total_collections == null){
                        this.collections = 0.00;
                        this.collections = this.collections.toFixed(2);
                    }
                    else{
                        this.collections = response.data.data[0].total_collections;
                        this.collections = this.collections.toFixed(2);
                    }
                    
                })
                // .catch(function(error){
                //     console.log(error);
                // })
            },
            getmonthlytotalCollection(){
                axios
                .get("api/monthly_collection")
                .then(response=>{
                    if(response.data.data[0].monthly_total_collections == null){
                        this.monthly = 0.00;
                        this.monthly = this.monthly.toFixed(2);
                    }
                    else{
                        this.monthly = response.data.data[0].monthly_total_collections;
                        this.monthly = this.monthly.toFixed(2);
                    }
                    
                })
                // .catch(function(error){
                //     console.log(error);
                // })
            },
        }
    }
</script>
