<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-12">

                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Appointment Tracker</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                        <div class="col-md-12 table-height">
                            <div class="row">
                                            <div class="offset-8 col-md-4">
                                                <input
                                                    v-model="search"
                                                    type="text"
                                                    name="search"
                                                    placeholder="Search here..."
                                                    class="form-control"
                                                />
                                            </div>
                                        </div><br>
                                    <table
                                        class="table table-hover table-striped dave-table"
                                    >
                                        <thead class="dave-thead">
                                            <tr>
                                                <th style="text-align:center;">Appointment #</th>
                                                <th style="text-align:center;">Appointment Date</th>
                                                <th style="text-align:center;">Status</th>
                                                <th style="text-align:center;">Reference #</th>
                                                <th style="text-align:center;">Package Name</th>
                                                <th style="text-align:center;">Description</th>
                                                <th style="text-align:center;">Time</th>
                                                <th style="text-align:center;">Package Price</th>
                                                <th style="text-align:center;">Instructor</th>
                                                <th style="text-align:center;">If cancelled (Reason)</th>
                                                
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
                                                <td style="text-align:center;">
                                                    {{ item.package_price }}
                                                </td>
                                                <td style="text-align:center;">
                                                    {{ item.instructor_name }}
                                                </td>                                                  
                                                <td style="text-align:left;">
                                                    {{ item.reason }}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                            </div>
                            <div class="row" v-if="hide.reference">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Reference</label>
                                        <input type="text" v-model="header.reference_no" class="form-control" :disabled="hide.disabled" required/>
                                    </div>
                                </div>
                                <div class="col-md-6 text-center">
                                    <h6><b>SCAN AND PAY</b></h6>
                                    <img src="img/gcash.jpg">
                                </div>
                            </div>
                            <div class="row" v-if="hide.reference">
                                <div class="col-md-12 text-right">
                                    <button @click="save()" type="button" class="btn btn-md btn-success"><b><i class="fa fa-edit"></i> FOR VERIFICATION</b></button>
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
                slots_available : 20,
                slot_display: 0,
                dates: [],
                packages: [],
                rows: [],
                id:[],
                search: "",
                searchpackage: "",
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
                    package_idlink: ""
                }
            };
        },

        mounted() {
            this.getData();
            // this.getPackage();
            // this.getSlot();
        },

        methods:{
            // getPackage() {
            // axios
            //     .get("api/get_package")
            //     .then(response => {
            //         this.packages = response.data;
            //     })
            //     .catch(function(error) {
            //         console.log(error);
            //     });
            // },

            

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
                this.hide.reference = false;
                this.hide.disabled = false;
            }
            else if(this.header.status == "FOR PAYMENT"){
                this.hide.reference = true;
                this.hide.disabled = false;
            }
            else if(this.header.status == "REF NOT FOUND"){
                this.hide.reference = true;
                this.hide.disabled = false;
            }
            else if(this.header.status == "VERIFIED"){
                this.hide.reference = false;
                this.hide.disabled = false;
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
                    package_idlink: ""
                };
                this.getSlot();
            },

          

            getData() {
            axios
                .get("api/appointment_get")
                .then(response => {
                    this.rows = response.data;
                    console.log(this.rows);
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
                    
                    this.slots_available = parseFloat(this.slots_available) - parseFloat(this.dates);
                    this.slot_display = this.slots_available;
                    console.log(this.slots_available);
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
                if(!this.header.reference_no){
                    toast.fire({
                            icon: "warning",
                            title: "Please enter the Gcash reference number."
                        });
                }
                else if(!this.header.appointment_id){
                    toast.fire({
                            icon: "warning",
                            title: "Choose an appointment first."
                        });
                }
                else{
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
                            item.appointment_number.toLowerCase().includes(v) ||
                            item.reference_no.toLowerCase().includes(v) ||
                            item.package_name.toLowerCase().includes(v) ||
                            item.package_desc.toLowerCase().includes(v)
                        );
                });
            }
        }
    }
</script>
