document.addEventListener("DOMContentLoaded", function(){


    document.querySelectorAll(".lesson-list").forEach(function(list){


        let changed = false;


        const saveButton = list
            .closest(".card-body")
            .querySelector(".save-order-btn");



        new Sortable(list, {

            animation:150,

            handle:".drag-handle",


            onEnd:function(){


                changed = true;


                if(saveButton){

                    saveButton.classList.remove("d-none");

                }


            }


        });



        if(saveButton){


            saveButton.addEventListener("click", function(){


                let lessons=[];


                list.querySelectorAll(".lesson-item")
                .forEach(function(item,index){


                    lessons.push({

                        id:item.dataset.id,

                        order:index + 1

                    });


                });



                saveButton.disabled=true;

                saveButton.innerHTML =
                    '<i class="fa fa-spinner fa-spin"></i> Saving...';



                fetch("save_lesson_order.php",{


                    method:"POST",

                    headers:{

                        "Content-Type":"application/json"

                    },


                    body:JSON.stringify(lessons)


                })

                .then(response=>response.json())


                .then(data=>{


                    if(data.status==="success"){


                        saveButton.innerHTML =
                        '<i class="fa fa-check"></i> Saved';



                        setTimeout(()=>{


                            saveButton.classList.add("d-none");


                            saveButton.innerHTML =
                            '<i class="fa fa-save me-1"></i> Save Lesson Order';


                            saveButton.disabled=false;


                        },2000);


                    }


                })


                .catch(error=>{


                    console.error(error);


                    saveButton.innerHTML="Save Failed";

                    saveButton.disabled=false;


                });



            });


        }


    });


});