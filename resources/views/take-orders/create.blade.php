<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Toma de pedidos') }}
        </h2>
    </x-slot>


    <div class="p-6 text-gray-900">
        <select onchange="window.location.href='/orders/take/tables/'+ this.value">
            <option value="{{$selectedTable->id==null ? 'selected' : '' }}">--Seleccione mesa--</option>
            @foreach($tables as $table)
            <option value="{{$table->id}}"
                {{$selectedTable->id == $table->id ? 'selected' : ''}}>
                {{$table->name}}
            </option>
            @endforeach
        </select>
    </div>



    <div x-data="takeOrders">
        <div class="py-6">

            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">

                            <template x-for="entry in menuEntries">
                                <div class="p-5 bg-indigo-100 rounded shadow-md text-center">
                                    <div class="font-bold" x-text="entry.name"></div>
                                    <div class="text-sm text-gray-600" x-text="entry.descripcion"></div>
                                    <div x-text="'$'+entry.price/100"></div>
                                    <div>
                                        <template x-if="!isMenuEntryInSelectedTable(entry)">

                                            <button @click="addToOrder(entry, 1)" class="bg-blue-950 text-white px-5 rounded">Añadir</button>

                                        </template>
                                    </div>
                                </div>
                            </template>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div class="space-y-2">


                            <div class="grid grid-cols-5 font-bold">
                                <div>Descripcion</div>
                                <div class="text-center">Precio</div>
                                <div class="text-center">Cantidad</div>
                                <div class="text-center">Notas</div>
                                <div class="text-center">Acciones</div>
                            </div>

                            <template x-for="order in selectedTable.orders" :key="order.id">
                                <div class="grid grid-cols-5 ">
                                    <div x-text="order.menu_entry.name"></div>
                                    <div class="text-center"  x-text="'$'+ order.menu_entry.price/100"></div>
                                    <div class="text-center" x-text="order.quantity"></div>
                                    <div>
                                        <textarea x-model="order.notes">

                                        </textarea>
                                        <button @click="updateOrder(order,{notes:order.notes})" class="bg-blue-950 text-white px-5 rounded">Actualizar</button>
                                    </div>
                                    <div class="text-center">
                                        <button @click="updateOrder(order,{quantity:order.quantity+1})" class="bg-blue-950 text-white px-5 rounded">+</button>
                                        <button @click="updateOrder(order,{quantity:order.quantity-1})" class="bg-blue-950 text-white px-5 rounded">-</button>
                                    </div>
                                </div>
                            </template>



                        </div>

                    </div>
                </div>
            </div>
        </div>

       <div class="py-6">
        
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                  <button @click="clearTable" class="bg-blue-950 text-white px-5 rounded">Limpiar</button>
        </div>
    
       </div>


    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('takeOrders', () => ({

                menuEntries: {!!$menuEntries->toJson()!!},
                selectedTable: {!!$selectedTable->toJson()!!},

                //funcion para quitar los botones si ya estan añadidos 
                isMenuEntryInSelectedTable(entry) {
                    return this.selectedTable.orders.find(order => order.menu_entry_id == entry.id);
                },



                addToOrder(entry, quantity) {
                    axios.post('/orders/take/tables/' + this.selectedTable.id, {
                            menu_entry_id: entry.id,
                            quantity: quantity,
                        })
                        .then(response => {
                            // respuesta o actualizar el estado de la lista de ordenes
                            this.selectedTable.orders.push(response.data);
                            console.log('Orden agregada con éxito!', response.data);
                        })

                        .catch(error => {
                            console.error('Error al agregar orden:', error);
                        })

                },


                updateOrder(order, data) {
                    axios.put('/orders/'+ order.id, data)
                        .then(response => {
                            order.quantity=response.data.quantity;
                            if(order.quantity<=0){
                                //index encontrado 
                              let index=this.selectedTable.orders.findIndex(order=>order.id==response.data.id);
                               //borrar el index 
                               this.selectedTable.orders.splice(index,1);
                            }

                            console.log('Orden actualizada!', response.data);
                        })
                },
                clearTable(){
                   axios.delete('/orders/tables/' + this.selectedTable.id)
                   .then(response=>{
                      this.selectedTable.orders=[];
                   });
                },



            }));
        });
    </script>

</x-app-layout>