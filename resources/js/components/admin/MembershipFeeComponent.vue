<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>MEMBERSHIP FEE SETTING</b>
                        </h3>
                        <div class="card-tools"></div>
                    </div>
                    <div class="card-body">
                       <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>Membership Price</label>
                                    <input type="text" v-model="header.price" class="form-control text-right" required/>
                                </div>
                            </div>
                       </div>
                       <div class="row">
                            <div class="col-md-12 text-right">
                                <button @click="save()" class="btn btn-md btn-success"><i class="fa fa-cog"></i> <b>SET MEMBERSHIP FEE</b></button>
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
                search: "",
                packages: [],
                header: {
                    id: 1,
                    price: "0.00",
                    price_display: "0.00"
                }
            };
        },
        mounted() {
            this.getFee();
        },
        methods: {
            getFee(){
                axios
                .get("api/get_fee")
                .then(response =>{
                    this.rows = response.data;
                    this.header.price = response.data[0].price;
                    var x = this.header.price;
                    this.price_display = x.toLocaleString("en-US");
                    console.log(this.price_display);
                })
                .catch(function(error) {
                    console.log(error);
                });
            },

            save(){
                 var data = Object.assign({}, this.header);
                 this.$Progress.start();
                    axios
                        .post("api/save_fee", data)
                        .then(response => {
                            if (response.data.success) {
                                if (response.data.id) {
                                    this.header.id  = response.data.id;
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
                            this.getFee();
                        })
                        .catch(function(error) {
                            console.log(error);
                        });
            
            },
        },
    }
</script>
