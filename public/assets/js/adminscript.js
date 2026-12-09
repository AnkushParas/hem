if ($("#loginForm").length > 0) {
    $("#loginForm").validate({
        rules: {
            loginemail: {
                required: true,
                email: true,
            },
            loginpwd: {
                required: true,
            },
        },
        messages: {
            loginemail: {
                email: "Please enter valid email",
                required: "Please enter email",
                maxlength: "Upto 50 characters are allowed",
            },
            loginpwd: {
                required: "Please enter password",
            },
        },
        
        submitHandler: function(form) {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
                $.ajax({
                	type:"POST",
                    url: "checkLogin",
                    data: $(form).serialize(),
                    processData:false,
                    //contentType:false,
                    //cache:false,
                    //async:true,
                	success: function(data) {
                		//$('#answers').html(response);
                		//alert(data);
                		const obj = JSON.stringify(data)
                        var response = JSON.parse(obj);
                        
                        if(response.success=='true') {
                            $("#loginFormResponse .alert-link").html(response.message);
                            $('#loginFormResponse').show();
                            setTimeout(function() {
                                $('#loginFormResponse').fadeOut('slow');
                            }, 1000);
                            setTimeout(function(){
                                window.location.href= "admin/dashboard";
                            },2000); 
                        }  else {
                            $("#loginFormResponse .alert-link").html(response.message);
                            $('#loginFormResponse').show();
                            setTimeout(function() {
                                $('#loginFormResponse').fadeOut('slow');
                            }, 1000); 
                        } 
                	}            
                });		
        }
    })
}


$(".toggle-password").click(function() {
    $(this).toggleClass("fa-eye fa-eye-slash");
    input = $(this).parent().find("input");
    if (input.attr("type") == "password") {
        input.attr("type", "text");
    } else {
        input.attr("type", "password");
    }
});



  setTimeout(function() {
      $('#alertSuccess').slideUp();
    }, 3000);
    
    setTimeout(function() {
      $('#alertError').slideUp();
    }, 4000);

function addChoiceValidation() {
    var valid=true;

    if(!$("#addchoicename").val())
    {
        $("#Echoicename span").html("Please enter choice title");
        $('#Echoicename').show();
        setTimeout(function() {
           $('#Echoicename').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addchoiceimg").val())
    {
        $("#Eaddchoiceimg span").html("Please upload image");
        $('#Eaddchoiceimg').show();
        setTimeout(function() {
           $('#Eaddchoiceimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }

    return valid;     
}

function addCategoryValidation() {
    var valid=true;

    if(!$("#addcatname").val())
    {
        $("#Ecatname span").html("Please enter category title");
        $('#Ecatname').show();
        setTimeout(function() {
           $('#Ecatname').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addcatimg").val())
    {
        $("#Eaddcatimg span").html("Please upload image");
        $('#Eaddcatimg').show();
        setTimeout(function() {
           $('#Eaddcatimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }

    return valid;     
}


function addSubCategoryValidation() {
    var valid=true;

    if(!$("#addsubcatname").val())
    {
        $("#Esubcatname span").html("Please enter Subcategory title");
        $('#Esubcatname').show();
        setTimeout(function() {
           $('#Esubcatname').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addsubcatimg").val())
    {
        $("#Esubaddcatimg span").html("Please upload image");
        $('#Esubaddcatimg').show();
        setTimeout(function() {
           $('#Esubaddcatimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }

    return valid;     
}

function addTrackValidation() {
    var valid = true;
   
    if(!$("#addtrackname").val())
    {
        $("#Etrackname span").html("Please enter track title");
        $('#Etrackname').show();
        setTimeout(function() {
           $('#Etrackname').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
      if(!$("#addtrackimg").val())
    {
        $("#Eaddtrackimg span").html("Please upload Image");
        $('#Eaddtrackimg').show();
        setTimeout(function() {
          $('#Eaddtrackimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
       if(!$("#TrackSubCatid").val())
    {
        $("#ETrackSubCatid span").html("Please choose subcategory");
        $('#ETrackSubCatid').show();
        setTimeout(function() {
          $('#ETrackSubCatid').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
       if(!$("#intdesc").val())
    {
        $("#Eintdesc span").html("Please add description");
        $('#Eintdesc').show();
        setTimeout(function() {
          $('#Eintdesc').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    return valid;     
}

function addThemeValidation() {
    var valid=true;

    if(!$("#addthemename").val())
    {
        $("#Ethemename span").html("Please enter theme name");
        $('#Ethemename').show();
        setTimeout(function() {
           $('#Ethemename').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    return valid;     
}


function addnewThemeValidation() {
    var valid=true;
    
    if(!$("#addnewThemeimg").val())
    {
        $("#Eaddnthemeimg span").html("Please upload image");
        $('#Eaddnthemeimg').show();
        setTimeout(function() {
           $('#Eaddnthemeimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }

    return valid;     
}

function addMusicValidation() {
    var valid=true;

    if(!$("#addMusicname").val())
    {
        $("#Emusicname span").html("Please enter music name");
        $('#Emusicname').show();
        setTimeout(function() {
           $('#Emusicname').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    return valid;     
}


function addMusiccatValidation() {
    var valid=true;

    if(!$("#addmusiccatname").val())
    {
        $("#Emusiccatname span").html("Please enter music title");
        $('#Emusiccatname').show();
        setTimeout(function() {
           $('#Emusiccatname').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addmusictrack").val())
    {
        $("#Eaddmusictrack span").html("Please upload music");
        $('#Eaddmusictrack').show();
        setTimeout(function() {
           $('#Eaddmusictrack').fadeOut('slow');
        }, 2000); 
        valid=false;
    }
    if(!$("#addMusiccatimg").val())
    {
        $("#EaddMusiccatimg span").html("Please upload image");
        $('#EaddMusiccatimg').show();
        setTimeout(function() {
           $('#EaddMusiccatimg').fadeOut('slow');
        }, 1500); 
        valid=false;
    }

    return valid;     
}

function addSpeakerValidation() {
    var valid=true;

    if(!$("#addSpeakertitle").val())
    {
        $("#EspeakerTitle span").html("Please enter speaker title");
        $('#EspeakerTitle').show();
        setTimeout(function() {
           $('#EspeakerTitle').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
     if(!$("#addSpeakername").val())
    {
        $("#ESpeakername span").html("Please enter speaker name");
        $('#ESpeakername').show();
        setTimeout(function() {
           $('#ESpeakername').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addSpeakerimg").val())
    {
        $("#EaddSpeakerimg span").html("Please upload image");
        $('#EaddSpeakerimg').show();
        setTimeout(function() {
           $('#EaddSpeakerimg').fadeOut('slow');
        }, 2500); 
        valid=false;
    }

    return valid;     
}

function addFaqValidation() {
    var valid=true;

    if(!$("#addFaqtitle").val())
    {
        $("#EFaqTitle span").html("Please enter FAQ Title");
        $('#EFaqTitle').show();
        setTimeout(function() {
           $('#EFaqTitle').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
     if(!$("#addFaqDesc").val())
    {
        $("#EFaqDesc span").html("Please add Description");
        $('#EFaqDesc').show();
        setTimeout(function() {
           $('#EFaqDesc').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    return valid;     
}


// function addLegalTermValidation() {
//     var valid=true;

//     if(!$("#addtermname").val())
//     {
//         $("#Etermname span").html("Please enter legal term name");
//         $('#Etermname').show();
//         setTimeout(function() {
//           $('#Etermname').fadeOut('slow');
//         }, 2500); 
//         valid=false;
//     }
    
//     if(!$("#addDescription").val())
//     {
//         $("#EaddDescription span").html("Please add description");
//         $('#EaddDescription').show();
//         setTimeout(function() {
//           $('#EaddDescription').fadeOut('slow');
//         }, 2000); 
//         valid=false;
//     }
//     return valid;     
// }

function addsocialLinkValidation() {
    var valid=true;

    if(!$("#addLinkTitle").val())
    {
        $("#EaddLinkTitle span").html("Please enter social link title");
        $('#EaddLinkTitle').show();
        setTimeout(function() {
           $('#EaddLinkTitle').fadeOut('slow');
        }, 2500); 
        valid=false;
    }
    
    if(!$("#addsocialLink").val())
    {
        $("#EaddsocialLink span").html("Please enter social link URL");
        $('#EaddsocialLink').show();
        setTimeout(function() {
           $('#EaddsocialLink').fadeOut('slow');
        }, 2000); 
        valid=false;
    }
    if(!$("#addLinkimg").val())
    {
        $("#EaddLinkimg span").html("Please upload image");
        $('#EaddLinkimg').show();
        setTimeout(function() {
           $('#EaddLinkimg').fadeOut('slow');
        }, 1500); 
        valid=false;
    }

    return valid;     
}

$(document).ready(function() { 
    
    $(document).on("click", ".readmore_btn", function() {
        musicDescription = $(this).data('description');
        $("#readmoreDesc").text(musicDescription);
     });
     
     
    $(document).on("click", ".readmore_btn", function() {
        description = $(this).data('description');
        $("#readMoreDesc").text(description);
     });
     
    $(document).on("click", ".choicemodalBtn", function() {
        choiceName = $(this).data('choice-name');
        choiceID = $(this).data('choice-id');
        $("#editchoiceId").val(choiceID);
        $("#editchoicename").val(choiceName);
     });
     
    $(document).on("click", ".deleteChoicemodalBtn", function() {
        choiceID = $(this).data('choice-id');
        $("#delchoiceId").val(choiceID);
    });
     
    $(document).on("click", ".editcatmodalBtn", function() {
        catName = $(this).data('cat-name');
        catID = $(this).data('cat-id');
        $("#editcatname").val(catName);
        $("#editcatId").val(catID);
    });
    
    $(document).on("click", ".delcatmodalBtn", function() {
         catID = $(this).data('cat-id');
        $("#delcatId").val(catID);
    });
    
    $(document).on("click", ".suspendmodalcatBtn", function() {
        suspendcatID     = $(this).data('suspendcatid');
        suspendActiveStatus = $(this).data('user-active');
        $("#suspendCatId").val(suspendcatID);
        $("#suspendCatStatus").val(suspendActiveStatus);
    });
    
    $(document).on("click", ".suspendmodalBtn", function() {
        suspendUserID     = $(this).data('suspenduserid');
        suspendActiveStatus = $(this).data('user-active');
        $("#suspendUserId").val(suspendUserID);
        $("#suspendUserStatus").val(suspendActiveStatus);
    });
    
    $(document).on("click", ".removeusermodalBtn", function() {
        userID = $(this).data('user-id');
        $("#deluserId").val(userID);
    });
    
    $(document).on("click", ".submitremovetrackBtn", function() {
        trackID = $(this).data('rem-track');
        $("#remtrackId").val(trackID);
    });
    
    $(document).on("click", ".activeTrackmodalBtn", function() {
        trackID     = $(this).data('track-id');
        trackActiveStatus = $(this).data('track-active');
       
        //$("#suspendUserId").val(suspendUserID);
        //$("#suspendUserStatus").val(suspendActiveStatus);
    });
    
     
    //  $(document).on("click", ".customModalBtn", function(e) {
    //               e.preventDefault();
    //           $('#customModal').find('a').attr('href', $(this).attr('href'));
    //             $('#customMsg').html($(this).data("msg"));
    //             $('#customModal').modal('show');
    //  });
      $(document).on("click", ".customModalBtn", function(e) {
                  e.preventDefault();
                  var successMsg = $(this).data("success")?$(this).data("success"):'successfull';
                  var title = $(this).data("title")?$(this).data("title"):'Alert';
               $('#customModal').find('a').attr('href', $(this).attr('href'));
               $('#customModal').find('a').attr('data-success', successMsg);
               $('#customTitle').html(title);
                $('#customMsg').html($(this).data("msg"));
                $('#customModal').modal('show');
     });
        $(document).on("click", ".customModelActionBtn", function(e) {
        e.preventDefault(); 
        $(this).prop('disabled', true);
        var url = $(this).attr('href'); 
        var msg = $(this).data('success');
        $('#customResponse').html(msg); 
    
        setTimeout(function() {
            window.location.href = url; 
        }, 1000);
    });
    
    $(document).on("click", ".editTrackmodalBtn", function() {
        trackName = $(this).data('track-title');
        trackId = $(this).data('track-id');
        trackDesc = $(this).data('desc');
        trackCatID = $(this).data('track-cat-id');
        trackSubCatID = $(this).data('track-sub-cat-id');
        $("#editTrackname").val(trackName);
        $("#edittrackId").val(trackId);
        $("#desc").val(trackDesc);
        $('#editTrackCatid').val(trackCatID);
        $('#editTrackCatid').trigger('change');
         setTimeout(function() {
             $('#editTrackSubCatid').val(trackSubCatID);
            }, 500);
    });

    
    // $('.deleteTrackmodalBtn').click(function(){
    $(document).on("click", ".deleteTrackmodalBtn", function() {
        trackID = $(this).data('track-id');
        $("#delTrackId").val(trackID);
    });
    
    // $(".editmusicmodalBtn").click(function() {
    $(document).on("click", ".editmusicmodalBtn", function() {
        musicName = $(this).data('music-name');
        musicId = $(this).data('music-id');
        $("#editmusicname").val(musicName);
       $("#editmusicId").val(musicId);
    });
    
    //  $('.delMusicmodalBtn').click(function(){
    $(document).on("click", ".delMusicmodalBtn", function() {
        musicID = $(this).data('music-id');
        $("#delMusicId").val(musicID);
    });
    
    $(document).on("click", ".deletemusicDetailmodalBtn", function() {
        MusicID = $(this).data('music-id');
        $("#delMusicDetailId").val(MusicID);
    });
    
    //  $(".editthememodalBtn").click(function() {
    $(document).on("click", ".editthememodalBtn", function() {
        themeName = $(this).data('theme-name');
        themeId = $(this).data('theme-id');
        $("#editthemename").val(themeName);
       $("#editthemeId").val(themeId);
     });
     
    
    // $(".removeusermodalBtn").click(function() { 
    //     suspendUserID     = $(this).data('userid');
    //     suspendActiveStatus = $(this).data('user-active');
    //     $("#suspendUserId").val(suspendUserID);
    //     $("#suspendUserStatus").val(suspendActiveStatus);
    // });
    
    //  $(".editsubcatmodalBtn").click(function() {
    $(document).on("click", ".editsubcatmodalBtn", function() {
        subcatName = $(this).data('sub-cat-name');
        subcatID = $(this).data('sub-cat-id');
        $("#editsubcatname").val(subcatName);
       $("#editsubcatId").val(subcatID);
    });
     
    // $(".delSubcatmodalBtn").click(function() { 
    $(document).on("click", ".delSubcatmodalBtn", function() {
        var catID = $(this).attr('data-sub-cat-id');
        $("#delSubcatId").val(catID);
    });
    
    // $(".editSpeakermodalBtn").click(function() {
    $(document).on("click", ".editSpeakermodalBtn", function() {
    	
        speakerTitle = $(this).data('speaker-title');
        speakerName = $(this).data('speaker-name');
        SID = $(this).data('speaker-id');
        type = $(this).data('speaker-type');
        $("#editspeakerTitle").val(speakerTitle);
        $("#editspeakername").val(speakerName);
       $("#editspeakerId").val(SID);
       $('#editspeakertype option[value="' + type + '"]').prop('selected', true);

    });
     
    //  $(".delspeakermodalBtn").click(function() { 
    $(document).on("click", ".delspeakermodalBtn", function() {
        SID = $(this).data('speaker-id');
        $("#delspeakerId").val(SID);
    });
    
    
    //  $(".editFaqmodalBtn").click(function() {
    $(document).on("click", ".editFaqmodalBtn", function() {
        FaqTitle = $(this).data('faq-title');
        Faqdesc = $(this).data('faq-desc');
        FaqID = $(this).data('faq-id');
        $("#editFaqTitle").val(FaqTitle);
        $("#editFaqdesc").val(Faqdesc);
       $("#editFaqId").val(FaqID);
    });
     
    //   $(".delFaqmodalBtn").click(function() { 
    $(document).on("click", ".delFaqmodalBtn", function() {
        FaqID = $(this).data('faq-id');
        $("#delFaqId").val(FaqID);
    });
    
    // $(".addthemeModal").click(function() {
    //     themeID = $(this).data('theme-id');
    //     alert(themeID);
    //     $("#newthemeCat").val(themeID);
    // });
     
    $(document).on("click", ".editLegalTermmodalBtn", function() {
        termName = $(this).data('legal-term-name');
        termdesc = $(this).data('term-desc');
        termId = $(this).data('legal-term-id');
        $("#editTermName").val(termName);
        $("#editDescription").val(termdesc);
       $("#editLegalTermId").val(termId);
    });
     
    $(document).on("click", ".dellegalTermmodalBtn", function() {
        termId = $(this).data('legal-term-id');
        $("#delLegalTermId").val(termId);
    });
    
    $(document).on("click", ".editsocialmodalBtn", function() {
        sociallinkTitle = $(this).data('link-title');
        sociallinkName = $(this).data('link-name');
        sociallinkId = $(this).data('link-id');
        $("#editLinkTitle").val(sociallinkTitle);
        $("#editLinkname").val(sociallinkName);
        $("#editLinkId").val(sociallinkId);
    });
     
    $(document).on("click", ".deleteSocialLinkBtn", function() {
        linkID = $(this).data('link-id');
        $("#delLinkId").val(linkID);
    });
    

     
    $("#submiteditchoiceBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editchoiceForm")[0]); 
           
            $.ajax({ 
                url: 'editchoiceDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                   
                    if(response.success=='true') {
                        $("#editchoiceFormResponse .alert-link").html(response.message);
                        $('#editchoiceFormResponse').show();
                        setTimeout(function() {
                            $('#editchoiceFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editchoiceFormResponse .alert-link").html(response.message);  
                        $('#editchoiceFormResponse').show();
                        setTimeout(function() {
                            $('#editchoiceFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                   
                }
            });
    });
    
    
    $("#submiteditcatBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editcatForm")[0]); 
           
            $.ajax({ 
                url: 'editcatDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editcatFormResponse .alert-link").html(response.message);
                        $('#editcatFormResponse').show();
                        setTimeout(function() {
                            $('#editcatFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editcatFormResponse .alert-link").html(response.message);  
                        $('#editcatFormResponse').show();
                        setTimeout(function() {
                            $('#editcatFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
   
     $("#delchoiceBtn").click(function() {
        choiceID = $('#delchoiceId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'choice_id': choiceID
            },
            url: 'deletechoiceDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delchoiceFormResponse .alert-link").html(response.message);
                    $('#delchoiceFormResponse').show();
                    setTimeout(function() {
                        $('#delchoiceFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delchoiceFormResponse .alert-link").html(response.message);  
                    $('#delchoiceFormResponse').show();
                    setTimeout(function() {
                        $('#delchoiceFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });

    $("#delcatBtn").click(function() {
        catID = $('#delcatId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'cat_id': catID
            },
            url: 'deletecatDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delcatFormResponse .alert-link").html(response.message);
                    $('#delcatFormResponse').show();
                    setTimeout(function() {
                        $('#delcatFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delcatFormResponse .alert-link").html(response.message);  
                    $('#delcatFormResponse').show();
                    setTimeout(function() {
                        $('#delcatFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    $("#addchoiceBtn").click(function() {
        var valid;
        valid = addChoiceValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addChoiceForm")[0]); 
            $.ajax({ 
                url: 'addChoice', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addChoiceFormResponse .alert-link").html(response.message);
                        $('#addChoiceFormResponse').show();
                        setTimeout(function() {
                            $('#addChoiceFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addChoiceFormResponse .alert-link").html(response.message);  
                        $('#addChoiceFormResponse').show();
                        setTimeout(function() {
                            $('#addChoiceFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    $("#addcatBtn").click(function() {
        var valid;
        valid = addCategoryValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addCategoryForm")[0]); 
            $.ajax({ 
                url: 'addCategory', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addCategoryFormResponse .alert-link").html(response.message);
                        $('#addCategoryFormResponse').show();
                        setTimeout(function() {
                            $('#addCategoryFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addCategoryFormResponse .alert-link").html(response.message);  
                        $('#addCategoryFormResponse').show();
                        setTimeout(function() {
                            $('#addCategoryFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    $("#addSubcatBtn").click(function() {
        var valid;
        valid = addSubCategoryValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addSubCategoryForm")[0]); 
            $.ajax({ 
                url: '../addSubCategory', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addSubCategoryFormResponse .alert-link").html(response.message);
                        $('#addSubCategoryFormResponse').show();
                        setTimeout(function() {
                            $('#addSubCategoryFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addSubCategoryFormResponse .alert-link").html(response.message);  
                        $('#addSubCategoryFormResponse').show();
                        setTimeout(function() {
                            $('#addSubCategoryFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    $("#submitsuspendUserBtn").click(function() {
        SuspendUserId = $('#suspendUserId').val();
        SuspendUserSt = $('#suspendUserStatus').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'user_id': SuspendUserId,
              'user_status': SuspendUserSt
            },
            url: 'suspendUser',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
              
                if(response.success=='true') {
                    $("#suspendUserFormResponse .alert-link").html(response.message);
                    $('#suspendUserFormResponse').show();
                    setTimeout(function() {
                        $('#suspendUserFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#suspendUserFormResponse .alert-link").html(response.message);  
                    $('#suspendUserFormResponse').show();
                    setTimeout(function() {
                        $('#suspendUserFormResponse').fadeOut('slow');
                    }, 2500); 
                } 
            }  
        });             
    });
    
    
    $("#submitsuspendCatBtn").click(function() {
        SuspendCatId = $('#suspendCatId').val();
        SuspendcatSt = $('#suspendCatStatus').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'cat_id': SuspendCatId,
              'cat_status': SuspendcatSt
            },
            url: 'suspendCat',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
              
                if(response.success=='true') {
                    $("#suspendCatFormResponse .alert-link").html(response.message);
                    $('#suspendCatFormResponse').show();
                    setTimeout(function() {
                        $('#suspendCatFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#suspendCatFormResponse .alert-link").html(response.message);  
                    $('#suspendCatFormResponse').show();
                    setTimeout(function() {
                        $('#suspendCatFormResponse').fadeOut('slow');
                    }, 2500); 
                } 
            }  
        });             
    });
    
    $("#deluserBtn").click(function() {
        userID = $('#deluserId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'user_id': userID
            },
            url: 'deleteuserDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#deluserFormResponse .alert-link").html(response.message);
                    $('#deluserFormResponse').show();
                    setTimeout(function() {
                        $('#deluserFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#deluserFormResponse .alert-link").html(response.message);  
                    $('#deluserFormResponse').show();
                    setTimeout(function() {
                        $('#deluserFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
    
    $("#submiteditsubcatBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editsubcatForm")[0]); 
           
            $.ajax({ 
                url: '../editsubcatDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editsubcatFormResponse .alert-link").html(response.message);
                        $('#editsubcatFormResponse').show();
                        setTimeout(function() {
                            $('#editsubcatFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editsubcatFormResponse .alert-link").html(response.message);  
                        $('#editsubcatFormResponse').show();
                        setTimeout(function() {
                            $('#editsubcatFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
    
    
    $("#delSubcatBtn").click(function() {
        
        var subCatID = $('#delSubcatId').val();
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'sub_cat_id': subCatID
            },
            url: 'deleteSubcatDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delcatsubFormResponse .alert-link").html(response.message);
                    $('#delcatsubFormResponse').show();
                    setTimeout(function() {
                        $('#delcatsubFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delcatsubFormResponse .alert-link").html(response.message);  
                    $('#delcatsubFormResponse').show();
                    setTimeout(function() {
                        $('#delcatsubFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });

        $("#addTrackBtn").click(function() { 
             
           
        var valid;
        valid = addTrackValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addtrackForm")[0]); 
            $.ajax({ 
                url: 'addTrackManagement', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addtrackFormResponse .alert-link").html(response.message);
                        $('#addtrackFormResponse').show();
                        setTimeout(function() {
                            $('#addtrackFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addtrackFormResponse .alert-link").html(response.message);  
                        $('#addtrackFormResponse').show();
                        setTimeout(function() {
                            $('#addtrackFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
                $('#TrackCatid').on('change', function () {

                var catTrackId = this.value;

                $("#TrackSubCatid").html('');

                $.ajax({

                    url: 'getSubCats', 

                    type: 'POST',

                    data: {

                        cat_id: catTrackId,

                        _token: $('meta[name="csrf-token"]').attr('content')

                    },

                    dataType: 'json',

                    success: function (result) {

                        $('#TrackSubCatid').html('<option value="">-- Select Sub category --</option>');

                        $.each(result.subcategories, function (key, value) {

                            $("#TrackSubCatid").append('<option value="' + value

                                .id + '">' + value.sub_category_name + '</option>');

                        });

                       
                    }

                });

            });
            $('#TrackCatid').trigger('change');
            
             $("#submitEditTrackBtn").click(function() { 
              
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#edittrackForm")[0]); 
            $.ajax({ 
                url: 'editTrackManagement', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#edittrackFormResponse .alert-link").html(response.message);
                        $('#edittrackFormResponse').show();
                        setTimeout(function() {
                            $('#edittrackFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#edittrackFormResponse .alert-link").html(response.message);  
                        $('#edittrackFormResponse').show();
                        setTimeout(function() {
                            $('#edittrackFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
            
    });
    
    
    
    $('#editTrackCatid').on('change', function () {

                var catTrackId = this.value;

                $("#editTrackSubCatid").html('');

                $.ajax({

                    url: 'getSubCats', 

                    type: 'POST',

                    data: {

                        cat_id: catTrackId,

                        _token: $('meta[name="csrf-token"]').attr('content')

                    },

                    dataType: 'json',

                    success: function (result) {

                        $('#editTrackSubCatid').html('<option value="">-- Select Sub category --</option>');

                        $.each(result.subcategories, function (key, value) {

                            $("#editTrackSubCatid").append('<option value="' + value

                                .id + '">' + value.sub_category_name + '</option>');

                        });

                       
                    }

                });

            });
      $('#editTrackCatid').trigger('change');
    
    $("#delTrackBtn").click(function() {
        var trackID = $('#delTrackId').val();
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'track_id': trackID
            },
            url: 'deleteTrackDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delTrackFormResponse .alert-link").html(response.message);
                    $('#delTrackFormResponse').show();
                    setTimeout(function() {
                        $('#delTrackFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delTrackFormResponse .alert-link").html(response.message);  
                    $('#delTrackFormResponse').show();
                    setTimeout(function() {
                        $('#delTrackFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
    $("#addThemeBtn").click(function() {
        var valid;
        valid = addThemeValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addthemeForm")[0]); 
            $.ajax({ 
                url: 'addThemeCategory', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addThemeFormResponse .alert-link").html(response.message);
                        $('#addThemeFormResponse').show();
                        setTimeout(function() {
                            $('#addThemeFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addThemeFormResponse .alert-link").html(response.message);  
                        $('#addThemeFormResponse').show();
                        setTimeout(function() {
                            $('#addThemeFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    $("#submiteditthemeBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editThemeForm")[0]); 
           
            $.ajax({ 
                url: 'editthemeDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editthemeFormResponse .alert-link").html(response.message);
                        $('#editthemeFormResponse').show();
                        setTimeout(function() {
                            $('#editthemeFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editthemeFormResponse .alert-link").html(response.message);  
                        $('#editthemeFormResponse').show();
                        setTimeout(function() {
                            $('#editthemeFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    }); 

       
    $("#addnewThemeBtn").click(function() {
    	console.log('ok');
        var valid;
        valid = addnewThemeValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addnThemeForm")[0]); 
            $.ajax({ 
                url: 'addnewTheme', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addnThemeFormResponse .alert-link").html(response.message);
                        $('#addnThemeFormResponse').show();
                        setTimeout(function() {
                            $('#addnThemeFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addnThemeFormResponse .alert-link").html(response.message);  
                        $('#addnThemeFormResponse').show();
                        setTimeout(function() {
                            $('#addnThemeFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    
    $("#addMusicBtn").click(function() {
        var valid;
        valid = addMusicValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addMusicForm")[0]); 
            $.ajax({ 
                url: 'addMusicCategory', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addMusicFormResponse .alert-link").html(response.message);
                        $('#addMusicFormResponse').show();
                        setTimeout(function() {
                            $('#addMusicFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addMusicFormResponse .alert-link").html(response.message);  
                        $('#addMusicFormResponse').show();
                        setTimeout(function() {
                            $('#addMusicFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    
     $("#submiteditmusicBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editMusicForm")[0]); 
           
            $.ajax({ 
                url: 'editmusicDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editmusicFormResponse .alert-link").html(response.message);
                        $('#editmusicFormResponse').show();
                        setTimeout(function() {
                            $('#editmusicFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editmusicFormResponse .alert-link").html(response.message);  
                        $('#editmusicFormResponse').show();
                        setTimeout(function() {
                            $('#editmusicFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
    
    
    $("#delmusicBtn").click(function() {
        var musicID = $('#delMusicId').val();
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'music_id': musicID
            },
           
            url: 'deleteMusicDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delMusicFormResponse .alert-link").html(response.message);
                    $('#delMusicFormResponse').show();
                    setTimeout(function() {
                        $('#delMusicFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delMusicFormResponse .alert-link").html(response.message);  
                    $('#delMusicFormResponse').show();
                    setTimeout(function() {
                        $('#delMusicFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    $("#delMusicDetailBtn").click(function() {
        MusicID = $('#delMusicDetailId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'Music_id': MusicID
            },
            url: '../deleteMusic',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delMusicDetailFormResponse .alert-link").html(response.message);
                    $('#delMusicDetailFormResponse').show();
                    setTimeout(function() {
                        $('#delMusicDetailFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                       window.location.href= "";
                     },2000);              
                } else {
                    $("#delMusicDetailFormResponse .alert-link").html(response.message);  
                    $('#delMusicDetailFormResponse').show();
                    setTimeout(function() {
                        $('#delMusicDetailFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
     $("#addspeakerBtn").click(function() {
        var valid;
        valid = addSpeakerValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addSpeakerForm")[0]); 
            $.ajax({ 
                url: 'addSpeaker', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addSpeakerFormResponse .alert-link").html(response.message);
                        $('#addSpeakerFormResponse').show();
                        setTimeout(function() {
                            $('#addSpeakerFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addSpeakerFormResponse .alert-link").html(response.message);  
                        $('#addSpeakerFormResponse').show();
                        setTimeout(function() {
                            $('#addSpeakerFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
     $("#submiteditSpeakerBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editspeakerForm")[0]); 
           
            $.ajax({ 
                url: 'editSpeakerDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editSpeakerFormResponse .alert-link").html(response.message);
                        $('#editSpeakerFormResponse').show();
                        setTimeout(function() {
                            $('#editSpeakerFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editSpeakerFormResponse .alert-link").html(response.message);  
                        $('#editSpeakerFormResponse').show();
                        setTimeout(function() {
                            $('#editSpeakerFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
    
     $("#delspeakerBtn").click(function() {
        SID = $('#delspeakerId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'speaker_id': SID
            },
            url: 'deletespeakerDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delspeakerFormResponse .alert-link").html(response.message);
                    $('#delspeakerFormResponse').show();
                    setTimeout(function() {
                        $('#delspeakerFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delspeakerFormResponse .alert-link").html(response.message);  
                    $('#delspeakerFormResponse').show();
                    setTimeout(function() {
                        $('#delspeakerFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
    
     $("#addFaqBtn").click(function() {
        var valid;
        valid = addFaqValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addFaqForm")[0]); 
            $.ajax({ 
                url: 'addFAQ', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    //var response = JSON.parse(data);
                    const obj = JSON.stringify(data)
                    
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addFaqFormResponse .alert-link").html(response.message);
                        $('#addFaqFormResponse').show();
                        setTimeout(function() {
                            $('#addFaqFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addFaqFormResponse .alert-link").html(response.message);  
                        $('#addFaqFormResponse').show();
                        setTimeout(function() {
                            $('#addFaqFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    $("#submiteditFaqBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editFaqForm")[0]); 
           
            $.ajax({ 
                url: 'editFaqDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editFaqFormResponse .alert-link").html(response.message);
                        $('#editFaqFormResponse').show();
                        setTimeout(function() {
                            $('#editFaqFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editFaqFormResponse .alert-link").html(response.message);  
                        $('#editFaqFormResponse').show();
                        setTimeout(function() {
                            $('#editFaqFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
    
    $("#delFaqBtn").click(function() {
        FaqID = $('#delFaqId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'faq_id': FaqID
            },
            url: 'deleteFaqDetail',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delFaqFormResponse .alert-link").html(response.message);
                    $('#delFaqFormResponse').show();
                    setTimeout(function() {
                        $('#delFaqFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delFaqFormResponse .alert-link").html(response.message);  
                    $('#delFaqFormResponse').show();
                    setTimeout(function() {
                        $('#delFaqFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
     $("#addMusiccatBtn").click(function() {
        var valid;
        valid = addMusiccatValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addMusicCatForm")[0]);
            
            $.ajax({ 
                url: '../addMusic', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addMusicCatformResponse .alert-link").html(response.message);
                        $('#addMusicCatformResponse').show();
                        setTimeout(function() {
                            $('#addMusicCatformResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addMusicCatformResponse .alert-link").html(response.message);  
                        $('#addMusicCatformResponse').show();
                        setTimeout(function() {
                            $('#addMusicCatformResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
    $("#addLegalTermBtn").click(function() {
        var valid;
        valid = addLegalTermValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addLegalTermForm")[0]);
            
            $.ajax({ 
                url: 'addLegalTerm', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addLegalTermformResponse .alert-link").html(response.message);
                        $('#addLegalTermformResponse').show();
                        setTimeout(function() {
                            $('#addLegalTermformResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addLegalTermformResponse .alert-link").html(response.message);  
                        $('#addLegalTermformResponse').show();
                        setTimeout(function() {
                            $('#addLegalTermformResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
     $("#submiteditLegaltermBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editlegalTermForm")[0]); 
           
            $.ajax({ 
                url: 'editlegalTermDetail', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editLegalTermResponse .alert-link").html(response.message);
                        $('#editLegalTermResponse').show();
                        setTimeout(function() {
                            $('#editLegalTermResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editLegalTermResponse .alert-link").html(response.message);  
                        $('#editLegalTermResponse').show();
                        setTimeout(function() {
                            $('#editLegalTermResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    });  
    
    
    $("#delLegalTermBtn").click(function() {
         
        legaltermID = $('#delLegalTermId').val();
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'legalterm_id': legaltermID
            },
            url: 'deleteLegalTerm',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delLegalTermFormResponse .alert-link").html(response.message);
                    $('#delLegalTermFormResponse').show();
                    setTimeout(function() {
                        $('#delLegalTermFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                       window.location.href= "";
                     },2000);              
                } else {
                    $("#delLegalTermFormResponse .alert-link").html(response.message);  
                    $('#delLegalTermFormResponse').show();
                    setTimeout(function() {
                        $('#delLegalTermFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
      $("#addsocialLinkBtn").click(function() {
        var valid;
        valid = addsocialLinkValidation(); 
        if(valid)
        { 
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#addSocialForm")[0]); 
            $.ajax({ 
                url: 'addSocialLink', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);
                
                    if(response.success=='true') {
                        $("#addsocialFormResponse .alert-link").html(response.message);
                        $('#addsocialFormResponse').show();
                        setTimeout(function() {
                            $('#addsocialFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#addsocialFormResponse .alert-link").html(response.message);  
                        $('#addsocialFormResponse').show();
                        setTimeout(function() {
                            $('#addsocialFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 
                }
            });
        }     
    });
    
    
     $("#submitEditsocialLinkBtn").click(function() {
            $.ajaxSetup({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              }
            });
            var formData = new FormData($("#editSocialForm")[0]); 
           
            $.ajax({ 
                url: 'editSocialLink', 
                type: 'POST', 
                data: formData, 
                async: false, 
                cache: false, 
                contentType: false, 
                processData: false, 
                success: function(data) {
                    const obj = JSON.stringify(data)
                    var response = JSON.parse(obj);

                    if(response.success=='true') {
                        $("#editsocialFormResponse .alert-link").html(response.message);
                        $('#editsocialFormResponse').show();
                        setTimeout(function() {
                            $('#editsocialFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);              
                    } else {
                        $("#editsocialFormResponse .alert-link").html(response.message);  
                        $('#editsocialFormResponse').show();
                        setTimeout(function() {
                            $('#editsocialFormResponse').fadeOut('slow');
                        }, 2500); 
                    } 

                }
            });
    }); 
    
     $("#delSocialLinkBtn").click(function() {
        var linkID = $('#delLinkId').val();
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'POST',
            data:{
              'link_id': linkID
            },
            url: 'deleteSocialLink',
            success: function(data) {
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delSocialFormResponse .alert-link").html(response.message);
                    $('#delSocialFormResponse').show();
                    setTimeout(function() {
                        $('#delSocialFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delSocialFormResponse .alert-link").html(response.message);  
                    $('#delSocialFormResponse').show();
                    setTimeout(function() {
                        $('#delSocialFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
    $("#csvuploadBtn").click(function() {
        var formData = new FormData($("#uploadcsvForm")[0]); 
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.ajax({ 
            url: 'importCsvToDb', 
            type: 'POST', 
            data: formData, 
            async: false, 
            cache: false, 
            contentType: false, 
            processData: false, 
            success: function(data) {
                var response = JSON.parse(data);
                
                if(response.status==1) {
                        $("#uploadcsvFormResponse .alert-link").html(response.message);
                        $('#uploadcsvFormResponse').show();
                        setTimeout(function() {
                            $('#uploadcsvFormResponse').fadeOut('slow');
                        }, 1000); 
                        setTimeout(function(){
                            window.location.href= "";
                        },2000);          
                } else {
                        $("#uploadcsvFormResponse .alert-link").html('Something went wrong.');  
                        $('#uploadcsvFormResponse').show();
                         console.log(response.message);
                        setTimeout(function() {
                            $('#uploadcsvFormResponse').fadeOut('slow');
                        }, 2500); 
                }  
            },
            error: function(jqXHR, textStatus, errorThrown) {
                
            var errorMessage = "An error occurred: " + textStatus + " - " + errorThrown;
        
            console.log(errorMessage);
        
        } 
    
    
    
        });
        
    });
    
    $("#addtrackPlaylistBtn").click(function() {
        $.ajaxSetup({
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
        });
        var formData = new FormData($("#addTrackPlaylistForm")[0]); 
        $.ajax({ 
            url: 'addPlaylist', 
            type: 'POST', 
            data: formData, 
            async: false, 
            cache: false, 
            contentType: false, 
            processData: false, 
            success: function(data) {
                var response = JSON.parse(data);
            
                if(response.status==1) {
                    $("#addTrackPlaylistFormResponse .alert-link").html(response.message);
                    $('#addTrackPlaylistFormResponse').show();
                    setTimeout(function() {
                        $('#addTrackPlaylistFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#addTrackPlaylistFormResponse .alert-link").html(response.message);  
                    $('#addTrackPlaylistFormResponse').show();
                    setTimeout(function() {
                        $('#addTrackPlaylistFormResponse').fadeOut('slow');
                    }, 2500); 
                } 
            }
        });
    });
    
    $("#remtrackBtn").click(function() {
        trackID = $('#remtrackId').val();
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            type:'post',
            data:{
              'track_id': trackID
            },
            url: 'removePlaylist',
            success: function(data) {
                //const obj = JSON.stringify(data)
                var response = JSON.parse(data);
                
                if(response.status==1) {
                    $("#removePlayTrackFormResponse .alert-link").html(response.message);
                    $('#removePlayTrackFormResponse').show();
                    setTimeout(function() {
                        $('#removePlayTrackFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);          
                } else {
                    $("#removePlayTrackFormResponse .alert-link").html(response.message);  
                    $('#removePlayTrackFormResponse').show();
                    setTimeout(function() {
                        $('#removePlayTrackFormResponse').fadeOut('slow');
                    }, 2500); 
                }
            }  
        }); 
    });
    
    
    $('#backgroundmusicCat').on('change', function() {
        var musicCatId = this.value;
        
        $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        
        $.ajax({
            type:'POST',
            data:{
              'music_cat_id': musicCatId
            },
            url: '../filterAffirmation',
            success: function(data) {
                
                /*
                const obj = JSON.stringify(data)
                var response = JSON.parse(obj);
                
                if(response.success=='true') {
                    $("#delSocialFormResponse .alert-link").html(response.message);
                    $('#delSocialFormResponse').show();
                    setTimeout(function() {
                        $('#delSocialFormResponse').fadeOut('slow');
                    }, 1000); 
                    setTimeout(function(){
                        window.location.href= "";
                    },2000);              
                } else {
                    $("#delSocialFormResponse .alert-link").html(response.message);  
                    $('#delSocialFormResponse').show();
                    setTimeout(function() {
                        $('#delSocialFormResponse').fadeOut('slow');
                    }, 2500); 
                } 
                */
            }  
        }); 
    });
    
    
    
     $('#backgroundMusicCat').on('change', function() {
    var musicCatID = $('#backgroundMusicCat').find(":selected").val();
    $('#backgroundmusicAudio').html("<option value=''>Loading Data...</option>");

    var data = {
       
        musicCatID: musicCatID,
    };
 $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    $.ajax({
        url: "../getMusic",
        type: "POST",
        data: data,
        success: function(result) {
           
             var html_option =""
            $.each(result, function(key, value) {
                 html_option += "<option value='" + value.id + "'>" + value.background_title + "</option>";
            });
            $('#backgroundmusicAudio').html(html_option);
            
            // Assuming you want to set a selected value, uncomment and set appropriately
            // $('#backgroundmusicAudio').val(<?php if(!empty($post->cat_id)){ echo $post->cat_id;}else{echo '';} ?>);
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
});
     $('#saveTrackMusicBtn').on('click', function() {
         var trackId=$(this).data("id");
    var background_music_id= $('#backgroundmusicAudio').find(":selected").val();
   

    var data = {
        trackId:trackId,
        background_music_id: background_music_id,
    };
 $.ajaxSetup({
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
    $.ajax({
        url: "../updateTrackAudio",
        type: "POST",
        data: data,
        success: function(result) {
            $("#updateTrackMusicResponse .alert-link").html(result.message);  
             $('#updateTrackMusicResponse').show();
             setTimeout(function(){
                        window.location.href= "";
                    },2000);  
        },
        error: function(xhr, status, error) {
            console.error(error);
        }
    });
});
    

});











