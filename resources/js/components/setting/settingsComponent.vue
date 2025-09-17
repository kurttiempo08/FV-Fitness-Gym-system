<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9">
               <div class="card">
                
                <div class="card-header" style="background:rgb(52 58 64);color:white;">
                         <h3 class="card-title">
                            <b>Settings</b>

                        </h3>
                        <div class="card-tools"></div>
                    </div>   
                    
                    <div class="card-body">
                        <div class="col-md-5">
                                 <div class="form-group">
                                    <label>Home Title </label>
                                    <input type="text"  class="form-control" />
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
