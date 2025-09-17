<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Membership</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <!-- <form> -->
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Member Fullname</label>
                                        <input type="text" v-model="header.member_name" class="form-control"  disabled/>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Payment Date</label>
                                        <input type="date" v-model="header.payment_date" class="form-control" disabled/>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group" >
                                        <label>Membership Status</label>
                                        <input type="text" v-model="header.member_status" class="form-control" disabled/>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group" >
                                        <label>Membership fee</label>
                                        <input type="text" v-model="header.price" class="form-control text-right" disabled/>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group" >
                                        <label>Status</label>
                                        <input type="text" v-model="header.status" class="form-control" disabled/>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select v-model="header.member_type" class="form-control" required>
                                            <option value="STUDENT/SENIOR">STUDENT/SENIOR</option>
                                            <option value="REGULAR">REGULAR</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group" >
                                        <label>Gcash Reference</label>
                                        <input type="text" v-model="header.receipt" class="form-control"/>
                                    </div>
                                    <button @click="save()" class="btn btn-md btn-primary" type="button"><b><i class="fa fa-envelope" aria-hidden="true"></i> Send Gcash reference number</b></button>
                                    <button @click="pay()" class="btn btn-md btn-primary" type="button"><b><i class="fa fa-coins" aria-hidden="true"></i> Pay at gym</b></button>
                                </div>
                                <div class="col-md-4">
                                    <center><h6><b>Scan and Pay via Gcash</b></h6>
                                    <img src="img/gcash.jpg"></center>
                                </div>
                            </div><br>
                                <div class="row">
                                    <div class="col-md-12 text-right">
                                            <!-- <button class="btn btn-primary" @click="clearButton()" type="submit" bold>
                                                <i class="fa fa-eraser" aria-hidden="true"></i>
                                                    <b>CLEAR</b>
                                            </button> -->
                                            <!-- <button class="btn btn-primary" type="submit">
                                                <i class="fa fa-envelope" aria-hidden="true"></i>
                                                    <b>Send Gcash receipt number</b>
                                            </button> -->
                                        </div>
                                </div>
                            <!-- </form> -->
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
                membership_status: [],
                search: "",
                hide:{
                    reference: false,
                    disabled: false
                },
                header: {
                    member_id: "",
                    member_name: "",
                    user_id: "",
                    status: "",
                    date_registered: "",
                    receipt: "",
                    price: "0.00",
                    member_type: "",
                    payment_date: this.$root.formatDate(new Date()),
                    status : "",
                    member_status: "",
                    id : ""
                }
            };
        },

        mounted() {
            this.getData();
            this.getFee();
            this.getStatus();
        },

        methods:{

            getStatus(){
                axios
                .get("api/get_status")
                .then(response =>{
                    if(response.data.success){
                        var x = response.data.user[0].membership_status;
                        this.membership_status = response.data.user[0].membership_status;
                        this.header.member_status = this.membership_status;
                        this.header.status = response.data.user[0].status;
                        this.header.member_id = response.data.user[0].member_id;
                    }
                    else{
                        this.header.member_status = "NON-MEMBER";
                    }
                })
            },

            getFee(){
                axios
                .get("api/get_fee")
                .then(response =>{
                    this.rows = response.data;
                    this.header.price = response.data[0].price;
                    this.header.id = response.data[0].id;
                    console.log(response.data);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },
       
            clearButton() {
                this.header = {
                    member_id : "",
                    member_name: "",
                    user_id: "",
                    status: "",
                    payment_date: "",
                    date_registered: "",
                    receipt: "",
                    price: 0.00,
                    member_type: "",
                    payment_date: this.$root.formatDate(new Date())
                };
            },

            getData() {
            axios
                .get("api/getUser")
                .then(response => {
                    console.log(response);
                    this.rows = response.data;
                    this.header.member_name = response.data;
                    
                    // this.getStatus();
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            pay(){
                if(this.header.member_status == "MEMBER"){
                    toast.fire({
                        icon: "warning",
                        title: "You are already member"
                    });
                }
                else{
                    console.log("here");
                    var data = Object.assign({}, this.header);
                    this.$Progress.start();
                        axios
                            .post("api/pay_at_gym", data)
                            .then(response => {
                                if (response.data.success) {
                                    if (response.data.id) {
                                        this.header.member_id  = response.data.id;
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
                                this.getFee();
                                this.getStatus();
                                this.clearButton();
                            })
                            .catch(function(error) {
                                console.log(error);
                            });
                    }
            },

            save(){
                if(this.header.member_status == "MEMBER"){
                    toast.fire({
                        icon: "warning",
                        title: "You are already member"
                    });
                }
                else if(!this.header.reference){
                    toast.fire({
                        icon: "warning",
                        title: "Plese input GCash reference number"
                    });
                }
                else{
                    var data = Object.assign({}, this.header);
                    this.$Progress.start();
                        axios
                            .post("api/save_member", data)
                            .then(response => {
                                if (response.data.success) {
                                    if (response.data.id) {
                                        this.header.member_id  = response.data.id;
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
                                this.getFee();
                                this.getStatus();
                                this.clearButton();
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
                                item.appointment_date.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
