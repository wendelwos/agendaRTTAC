$(document).ready(function () {
	$("#formGerenciarSalas").on("submit",function(e){
		e.preventDefault();

		if($(this).valid()){

			Swal.fire({
	        	title: 'Aguarde!',
	        	text: "Validando suas informações",
	      		showCancelButton: false,
				showCloseButton: false,
				icon:'warning',
				showConfirmButton: false,
				allowOutsideClick:false

	        }); 


			$.ajax({
	            url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-sala.php",
	            type: "POST",  
	            dataType: 'json',
	            data:$(this).serialize(),
	            success: function( response ) { 
		          if(response.sucesso){

		          	Swal.fire({
	                    title: 'Atenção!',
	                    text: response.mensagem
	                }); 
		          	location.reload();
			          	
		          }
	            },
	            error: function (request, status, error) {

	            }
	        });

		}

	});

	$( "#formGerenciarSalas" ).validate({
		onkeyup: false,
	 	rules: {	
		    unidade: {
		      required: true
		    },
		    sala: {
		      required: true
		    },
		    quantidade:{
		      required: true
		    }		    
	  	},
	  	messages:{
		  	unidade:{
		  		required:'Selecione a unidade'
		  	},
		  	sala:{
		  		required:'Digite o nome da sala'
		  	},
		  	quantidade:{
		  		required:'Selecione a quantidade'
		  	}	  	
		}
		
	});

	$(".editar-sala").on("click",function(e){
		e.preventDefault();

		$("select[name=unidade]").val($(this).data('unidade'));
		$("input[name=sala]").val($(this).data('sala'));
		$("select[name=quantidade]").val($(this).data('quantidade'));
		$("input[name=id]").val($(this).data('id'));

		 $('html,body').animate({
	        scrollTop: $("#left-sidebar").offset().top - 100
	    }, 'slow');
	});

	$(".excluir-sala").on("click",function(e){
		e.preventDefault();
		const salaId = $(this).data('id');
		const salaNome = $(this).data('sala');
			Swal.fire({
				title: 'Atenção!',
				text: `Tem certeza que deseja excluir a sala "${salaNome}"?`,
				icon: 'warning',
				showCancelButton: true,
				confirmButtonColor: '#3085d6',
				cancelButtonColor: '#d33',
				confirmButtonText: 'Sim, Excluir'
			}).then((result) => {
				if (result.isConfirmed) {
					Swal.fire({
						title: 'Aguarde!',
						text: "Excluindo sala",
						showCancelButton: false,
						showCloseButton: false,
						icon:'warning',
						showConfirmButton: false,
						allowOutsideClick:false

					}); 

					$.ajax({
						url: "/wp-content/themes/boxshop/sistema-agendamento/excluir-sala.php",
						type: "POST",  
						dataType: 'json',
						data:{id:salaId},
						success: function( response ) { 
						if(response.sucesso){

							Swal.fire({
								title: 'Feito!',
								text: response.mensagem
							}); 
							location.reload();
								
						}
						},
						error: function (request, status, error) {

						}
					});
				}
			});	
	});

});