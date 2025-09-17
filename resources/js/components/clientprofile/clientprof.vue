<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Profile</b>

                        </h3>
                        <div class="card-tools"></div>
                    </div>   
                    <div class="card-body">
                        <div class="col-md-10 table-height">
                                 <div class="form-group">
                                    <label>Change name</label>
                                    <input type="text"  class="form-control" />
                                    <div class="input-group input-group-sm" style="height: 400px;"></div>
                             </div>
                         </div>
                         <div class="row">
                            <div class="col-md-12 text-right">
                                <button @click="save()" class="btn btn-md btn-success"><i class="fa fa-cog"></i> <b>Save Changes</b></button>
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
        mounted() {
            console.log('Component mounted.')
        }
    }
</script>
