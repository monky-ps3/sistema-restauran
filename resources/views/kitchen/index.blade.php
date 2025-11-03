<x-app-layout>
    <x-slot name="header">
   
    </x-slot>
<br>
    <div x-data="kitchen">

          <!-- pedidos pendientes-->
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h2 class="font-bold text-lg">Órdenes en preparación</h2>
            </div>
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                           
                        <div class="space-y-2">

                        <div class="grid grid-cols-5 font-bold text-center border-b pb-1">
                            <div>Descripción</div>
                            <div>Notas</div>
                            <div>Cantidad</div>
                            <div>Mesa</div>
                            <div>Acciones</div>
                        </div>
                        <template x-for="order in pendingOrders" :key="order.id">
                            <div class="grid grid-cols-5 text-center items-center py-1 border-b border-gray-200">
                                <div x-text="order.menu_entry.name"></div>
                                <div x-text="order.notes"></div>
                                <div x-text="order.quantity"></div>
                                <div x-text="order.table.name"></div>
                                <div>
                                    <button @click="updateOrderToPreparing(order)" class="bg-blue-950 text-white px-4 py-1 rounded hover:bg-blue-800">
                                        Preparar
                                    </button>
                                </div>
                            </div>
                        </template>

                        </div>
                    </div>
                </div>
            </div>
        </div>




         <!-- ordenes en preparacion -->
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="font-bold text-lg">Órdenes en preparación</h2>
    </div>
        <div class="py-6">
                 <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="space-y-2">


                            <div class="grid grid-cols-5 font-bold text-center border-b pb-1">
                                <div>Descripción</div>
                                <div>Notas</div>
                                <div>Cantidad</div>
                                <div>Mesa</div>
                                <div>Acción</div>
                            </div>

                            <template x-for="order in preparingOrders" :key="order.id">
                                <div class="grid grid-cols-5 text-center items-center py-1 border-b border-gray-200">
                                    <div x-text="order.menu_entry.name"></div>
                                    <div x-text="order.notes"></div>
                                    <div x-text="order.quantity"></div>
                                    <div x-text="order.table.name"></div>
                                        <div>
                                        <button @click="updateOrderToCompleted(order)" class="bg-blue-950 text-white px-4 py-1 rounded hover:bg-blue-800">
                                           Listo
                                        </button>
                                    </div>
                                </div>
                            </template>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    <!-- ordenes completadas -->
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
             <h2 class="font-bold text-lg">Órdenes completadas</h2>
        </div>
        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="space-y-2">


                             <div class="grid grid-cols-5 font-bold text-center border-b pb-1">
                                <div>Descripcion</div>
                                <div class="text-center">Notas</div>
                                <div class="text-center">Cantidad</div>
                                <div class="text-center">Mesa</div>
                                <div class="text-center">Acciones</div>
                            </div>

                            <template x-for="order in completedOrders" :key="order.id">
                                <div class="grid grid-cols-5 text-center items-center py-1 border-b border-gray-200">
                                    <div x-text="order.menu_entry.name"></div>
                                    <div x-text="order.notes"></div>
                                    <div x-text="order.quantity"></div>
                                    <div x-text="order.table.name"></div>
                                    <div>
                                        <button>✅</button>
                                    </div>
                                </div>
                            </template>



                        </div>

                    </div>
                </div>
            </div>
        </div>


    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('kitchen', () => ({
                   init(){
                    setInterval(()=>{
          //peticion alservidior cada 30 milisegundos 
          axios.get('/orders/kitchen')
                       .then(response=>{
                        this.pendingOrders=response.data;
                       })
                    },3000);
                   },

                pendingOrders: {!!$pendingOrders->toJson()!!},
                preparingOrders: {!!$preparingOrders->toJson()!!},
                completedOrders: {!!$completedOrders->toJson()!!},
                orderStatus:{!! json_encode($orderStatus)!!},

                
                updateOrderToPreparing(order){
                    this.updateStatusOrder(order,{status: this.orderStatus.Preparing })
                    .then(response=>{
                      let index = this.pendingOrders.findIndex(pendingOrder=>pendingOrder.id==order.id);
                    //elimina 
                    this.pendingOrders.splice(index,1);
                    //empuja al siguiente
                    this.preparingOrders.push(response.data);
                    });

                },
                updateOrderToCompleted(order){
                    this.updateStatusOrder(order,{status: this.orderStatus.Completed})
                          .then(response=>{
                         let index = this.preparingOrders.findIndex(preparingOrder=>preparingOrder.id==order.id);
                    //elimina 
                    this.preparingOrders.splice(index,1);
                    //empuja al siguiente
                    this.completedOrders.push(response.data);
                    });
                },


                updateStatusOrder(order,data){
                  return axios.put('/update-orders-status/'+ order.id,data)

            //                //entonces
            //    .then(response => {
            //     if(data.status=='completed'){
            //        let index = this.preparingOrders.findIndex(preparingOrder=>preparingOrder.id==order.id);
            //         //elimina 
            //         this.preparingOrders.splice(index,1);
            //         //empuja al siguiente
            //         this.completedOrders.push(response.data);
            //     }
            //     if(data.status=='preparing'){
            //           let index = this.pendingOrders.findIndex(pendingOrder=>pendingOrder.id==order.id);
            //         //elimina 
            //         this.pendingOrders.splice(index,1);
            //         //empuja al siguiente
            //         this.preparingOrders.push(response.data);
            //     }
                  
            //     })
                 .catch(error => {
                    console.error('Error al actualizar el estado:', error);
                });
                }
               
        
            }));
        });
    </script>
</x-app-layout>