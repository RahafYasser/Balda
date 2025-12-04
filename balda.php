<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
    <meta/ charset="UTF-8"/>
    <link href="css/style.css" type="text/css" rel="stylesheet" />
<title>بلدة</title>
<link rel="icon" type="image/jpeg" href="image/123.jpg">


</head>
<body>

<div class="header">
  <img src="image/753.jpg" title="Logo" class="dd" width="60" height="60" />

  <div id="blocks">
<p class="block" title="الرئيسية" onclick="location.reload()" style="cursor:pointer;">
  الرئيسية
</p>
   <button type="button" onclick="openPopup()" class="blockk">
  تقديم الشكوى
</button>

<script>
function openPopup() {
    let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;
    let popup = window.open("", "popup", `width=${screenWidth},height=${screenHeight},scrollbars=yes,resizable=yes`);

    popup.document.write(`
        <html>
        <head>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
            <title>تقديم الشكوى</title>
            <style>
                body{
      background-color:beige;       
      font-family: "Cairo", sans-serif;
      height: 100vh;            
      margin: 0;                                 
      direction: rtl;                 
    }
        h1.h{
          text-align: center;
          font-family:Cairo;
          color: #003308;
          text-shadow: 2px 2px 0px #FFFFFF, 5px 4px 0px rgba(0,0,0,0.15);
        }
        div.f {
        margin: 0 auto;   
        width: 500px;
        height: 550px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);  
        background: #003308; 
        display: block; 
        float:center;
      }

        input.t{
        float:right;
        height: 20px;   
         width: 250px; 
         text-align: center;
         margin-right: 5%;
         border-radius:8px;
         background: beige;
       }
         label.l {
         display: block;
        font-weight: bold;
        text-align: right;
        margin-top: 3%;
        margin-right: 2%;
        color: beige;
    }
    button.e{
      color:beige;
      background:#003308;
      cursor: pointer;
      border: none;
      width: 150px;        
     height: 50px;       
     font-size: 18px;     
     padding: 3px;      
     border-radius:8px;
     margin-right: 3%;
     margin-top: 2%;
     float: center;
    }
    textarea{
     margin-right: 5%;
    border-radius:8px;
    margin-top: 3%;
    background: beige;
    }
   div.f2{
    margin-top: 3%;
    float:center;
    margin-right: 34%;
   }
   h2.w{
    text-align: center;

   }
   h2.d{
    text-align: center;
    color:beige;
    font-family:Cairo;

   }
  label.upload-icon {
  display: inline-block;
  padding: 10px 20px;
  background-color: beige;
  color:#003308;
  border-radius: 10px;
  cursor: pointer;
  font-size: 18px;
  transition: 0.2s;
}



            </style>
        </head>
        <body>
            <h1 class="h">نموذج تقديم شكوى </h1>
<h2 class="w">اختر المنطقة </h2>
  <form action="data.php" method="post" enctype="multipart/form-data">

  
  <div class="f2">
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
      <label><input type="radio" name="area" value="الحارة الغربية" checked /> الحارة الغربية</label>
      <label><input type="radio" name="area" value="منطقة الجسر" /> منطقة الجسر</label>
      <label><input type="radio" name="area" value="بير قوزا" /> بير قوزا</label>
      <label><input type="radio" name="area" value="الحارة الفوقا" /> الحارة الفوقا</label>
      <label><input type="radio" name="area" value="الحارة التحتا" /> الحارة التحتا</label>
    </div>
    <br>
  </div>


  <div class="f">
    <h2 class="d">طلب تقديم الشكوى</h2>

    <label for="name" class="l">الاسم</label>
    <input type="text" id="name" name="name" required class="t">
    <br>

    <label for="nid" class="l">رقم الهوية</label>
    <input id="nid" name="nid" type="text" inputmode="numeric" maxlength="9" class="t">
    <br>

    <label for="phone" class="l">رقم الجوال</label>
    <input id="phone" name="phone" type="tel" inputmode="tel" maxlength="10" placeholder="059" class="t">
    <br>

    <label for="message" class="l">الرسالة</label>
    <textarea id="message" name="message" rows="8" cols="50"></textarea>
    <br>

    <!-- إضافة صورة -->
    <label for="upload" class="upload-icon">📷 إضافة صورة</label>
    <input type="file" id="upload" name="upload" accept="image/*" style="display:none;">

    <br>
  </div>

  <button type="submit" class="e" name="form1">إرسال</button>
</form>

        </body>
        </html>
    `);

    popup.document.close();
}
</script>

     <a href="https://www.facebook.com/profile.php?id=100064662432929&locale=ar_AR" title="الإعلانات">الإعلانات</a>
   <button onclick="showResult()" class="blockk">تواصل معنا</button>

<script>
function showResult() {
    alert("📧 baladiya.office@gmail.com\n🕿‎059-700-7000");
}
</script>

</script>
 
  </div>
</div>
  <div class="ss">
   <img src="image/000.jpg" width="100% "height=50% class="tt"/>
<div class="aa">
    أهلاً بكم في موقع بلدة - هنا لتلبية احتياجاتكم وخدمتكم بشكل أفضل
</div>
<div class="ll">خدمات البلدية</div>

<div class="pic">
  <div class="ser">
    <button onclick="openPage1()">
    <img src="image/1.jpg" class="a" title="خدمات البنية التحتية">
</button>

<script>
function openPage1() {
  let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;
    let newWindow = window.open("", "page1",`width=${screenWidth},height=${screenHeight},scrollbars=yes,resizable=yes`);
    newWindow.document.open();
    newWindow.document.write(`
  <html>
    <head>
      <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
        <style>
                 body{
                    background-color: beige;     
                    font-family: "Cairo", sans-serif;
                    direction: rtl;
                    margin: 0;
                }
                    h2{
                       text-align: center;
                       font-family:Cairo;
                       color: #003308;
                        text-shadow: 2px 2px 0px #FFFFFF, 5px 4px 0px rgba(0,0,0,0.15);
                    }
                        div.f2{
                        margin-top: 3%;
                         display: block; 
                        float:center;
                        margin-right:24%;

                        
                        }
                        div.f {
                        margin: 0 auto;   
                        width: 350px;
                        height: 300spx;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0,0,0,0.1);  
                        background: #003308; 
                        display: block; 
                        float:center;
                          }
                          label.upload-icon {
                             display: inline-block;
                             padding: 10px 20px;
                             background-color: beige;
                             color:#003308;
                             border-radius: 10px;
                            cursor: pointer;
                            font-size: 18px;
                            transition: 0.2s;
                            float:center;
                            }
                            label.l {
                              display: block;
                              font-weight: bold;
                              text-align: right;
                                margin-top: 3%;
                              margin-right: 2%;
                               color: beige;
                               }
                               input.t{
                                    float:right;
                                    height: 20px;   
                                    width: 250px; 
                                    text-align: center;
                                    margin-right: 5%;
                                    border-radius:8px;
                                     background: beige;
                                   }
                                      button.e{
                                        color:#003308;
                                        background:beige;
                                        cursor: pointer;
                                        border: 1px solid black;
                                        width: 60px;        
                                        height: 50px;       
                                        font-size: 18px;     
                                         padding: 3px;      
                                         border-radius:8px;
                                         margin-right: 3%;
                                         margin-top: 2%;
                                        }
                                         button.ee{
                                        color:beige;
                                        background:#003308;
                                        cursor: pointer;
                                        border: none;
                                        width: 60px;        
                                        height: 50px;       
                                        font-size: 18px;     
                                         padding: 3px;      
                                         border-radius:8px;
                                         margin-right: 50%;
                                         margin-top: 2%;

                                        }
                                         button.eee{
                                        color:beige;
                                        background:#003308;
                                        cursor: pointer;
                                        border: none;
                                        width: 60px;        
                                        height: 50px;       
                                        font-size: 18px;     
                                         padding: 3px;      
                                         border-radius:8px;
                                         margin-right: 10%;
                                         margin-top: 2%;
                                        }
                                         label.c{
                                         font size:20px;
                                           color:#003308;
                                           }
                                           form.f3{
                                           display: block; 
                                           margin-right:30%;
                                           }
                                         input.tt{
                                         height: 20px;   
                                         width: 250px; 
                                         text-align: center;
                                        margin-right: 1%;
                                         border-radius:8px;
                                         background:beige;

                                         }
                                 div.f2 label {
                                   font-size: 18px;
                                    }
                                   
                                         

            </style>
        </head>
 <body>
<h2> خدمات البنية التحتية </h2>

<form action="data.php" method="post">

  
  <div class="f">
    <label for="name" class="l">الاسم</label>
    <input type="text" id="name" name="name"  class="t">
    <br>

    <label for="nid" class="l">رقم الهوية</label>
    <input id="nid" name="nid" type="text" inputmode="numeric" maxlength="9" class="t">
    <br>

    <label for="phone" class="l">رقم الجوال</label>
    <input id="phone" name="phone" type="tel" inputmode="tel" maxlength="10" placeholder="059" class="t">
    <br>

    <label for="loc" class="l">الموقع</label>
    <input type="text" id="loc" name="loc"  class="t">
    <br><br>
  </div>
    <h2>نوع الخدمة</h2>

  <div class="f2">
    <label><input type="radio" name="Service" value="تعبيد وصيانة الشوارع" checked> تعبيد وصيانة الشوارع</label>
    <label><input type="radio" name="Service" value="إصلاح الحفر"> إصلاح الحفر</label>
    <label><input type="radio" name="Service" value="صيانة أعمدة الإنارة"> صيانة أعمدة الإنارة</label>
    <label><input type="radio" name="Service" value="الإبلاغ عن إنارة تالفة"> الإبلاغ عن إنارة تالفة</label>
    <label><input type="radio" name="Service" value="الإبلاغ عن تراكم النفايات"> الإبلاغ عن تراكم النفايات</label>
    <br>

    <label for="upload" class="upload-icon">&#128247; إضافة صورة</label>
    <input type="file" id="upload" name="image" accept="image/*" style="display:none;">
    <br>

    
    <h3>هل الطلب طارئ؟</h3>
    <label><input type="radio" name="urgent" value="نعم" > نعم (طارئ)</label>
    <label><input type="radio" name="urgent" value="لا"> لا (غير طارئ)</label>
    <br><br>
  </div>

  <button type="submit" class="ee"name="form2">إرسال</button>
<h2>تتبع حالة الطلب عبر رقم الهوية</h2>

  <label class="c">أدخل رقم الهوية:</label>
  <input type="text" name="iid" class="tt">

  <button type="submit"class="eee" name="kk">تتبع</button>
</form>




        </body>
        </html>
    `);
    newWindow.document.close();
}
</script>



<button onclick="openPage2()">
    <img src="image/4.jpg" class="a" title="دفع رسوم">
</button>
<script>
function openPage2() {
  let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;
    let newWindow = window.open("", "page2",`width=${screenWidth},height=${screenHeight},scrollbars=yes,resizable=yes`);
    newWindow.document.open();
    newWindow.document.write(`
    <html>
     <head>
      <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
      <style>
         body{
                    background-color: beige;     
                    font-family: "Cairo", sans-serif;
                    direction: rtl;
                    margin: 0;
                }
                    h1{
                       text-align: center;
                       font-family:Cairo;
                       color: #003308;
                       text-shadow: 2px 2px 0px #FFFFFF, 5px 4px 0px rgba(0,0,0,0.15);
                    }
                       h2{
                       text-align: center;
                       font-family:Cairo;
                       color: #003308;
                       font-size:22px;
                       }
                       div.f2{
                       margin-top: 3%;
                         display: block; 
                        float:center;
                        margin-right:36%;

                       }
                        div.f2 label {
                         font-size: 20px;
                         }
                         div.f {
                        margin: 0 auto;   
                        width: 350px;
                        height: 200px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0,0,0,0.1);  
                        background: #003308; 
                        display: block; 
                        float:center;
                        margin-top:5%;
                          }
                        input.t{
                         float:right;
                         height: 20px;   
                        width: 250px; 
                        text-align: center;
                        margin-right: 5%;
                         border-radius:8px;
                      background: beige;
                                   }
                       label.l {
                              display: block;
                              font-weight: bold;
                              text-align: right;
                                margin-top: 3%;
                              margin-right: 2%;
                               color: beige;
                               }
                               button.ee{
                                color:beige;
                                background:#003308;
                                cursor: pointer;
                                border: none;
                                width: 60px;        
                                height: 50px;       
                                font-size: 18px;     
                                 padding: 3px;      
                                 border-radius:8px;
                                margin-right: 50%;
                               margin-top: 2%;
                                 }
                                table {
                                 margin: 20px auto;
                                 border-collapse: collapse;
                                width: 350px;
                                 text-align: center;
                                 direction: rtl;
                                font-size: 18px; 
                                  color:#003308; 
                                 }

                            th {
                             background-color: #003308;
                             color: beige; 
                             padding: 10px;
                             font-size: 19px;
                            }

                       td {
                         background-color: beige
                         padding: 10px;
                         border: 1px solid #ccc;
                        }
                         /* صندوق الدفع */
                 .pay {
                      width: 350px;
                      margin: 40px auto;
                       background: #003300;
                        padding: 25px;
                        border-radius: 15px;
                        color: white;
                        font-family: "Cairo", sans-serif;
                     box-shadow: 0 0 8px rgba(0,0,0,0.2);
                    }

             .pay label {
                    display: block;
                    margin: 12px 0 5px;
                       font-size: 16px;
                     font-weight: bold;
                      } 

          .pay input,
            .pay select {
              width: 100%;
              padding: 10px;
              border: none;
              border-radius: 10px;
               font-size: 15px;
                outline: none;
                background: #ffffff;
                color: #000;
                box-sizing: border-box;
                  }
 
          .pay button {
               width: 100%;
                margin-top: 18px;
                 padding: 12px;
                background: #115511; 
                border: none;
                border-radius: 12px;
                 font-size: 18px;
                  font-weight: bold;
                  color: white;
                  cursor: pointer;
                  transition: 0.2s;
                    }

            .pay button:hover {
               background: #0d400d;
              }


      </style>
     </head>
     <body>
     <h1>دفع الرسوم </h1>
     <h2>التصنيفات </h2>
     <form action="data.php" method="post">

    <div class="f2">
        <label><input type="radio" name="type" value="تكلفة الكهرباء" checked> تكلفة الكهرباء</label>
        <label><input type="radio" name="type" value="تكلفة المياه"> تكلفة المياه</label>
        <label><input type="radio" name="type" value="تكلفة ترخيص بناء"> تكلفة ترخيص بناء</label>
    </div>

    <div class="f">
        <label for="name" class="l">اسم المشترك</label>
        <input type="text" id="name" name="name" required class="t">
        <br>

        <label for="nid" class="l">رقم المشترك</label>
        <input id="nid" name="nid" type="text" inputmode="numeric" class="t" required>
        <br>

        <label class="l">المبلغ</label>
       <input type="number" name="amont" placeholder="0.00" class="t">
    </div>

    <button type="submit" class="ee" name="form3">إرسال</button>

</form>
<table border="1" style="border-collapse: collapse; width: 300px; text-align: center;">
    <tr>
        <th>التصنيف</th>
        <th>قيمة الرسوم</th>
    </tr>

    <tr>
        <td>صيانة شبكة الكهرباء</td>
        <td>5.0000</td>
    </tr>

    <tr>
        <td>ضريبة معارف</td>
        <td>5.0000</td>
    </tr>

    <tr>
        <td>رسوم نفايات</td>
        <td>10.0000</td>
    </tr>

    <tr>
        <td>رسوم إنارة</td>
        <td>5.0000</td>
    </tr>

    <tr>
        <td>ديون سابقة</td>
        <td>---</td>
    </tr>
</table>

<h2>لدفع الرسوم</h2>
<form class="pay" action="data.php" method="post>
  <label>الاسم الكامل</label>
  <input type="text" placeholder="أدخل اسمك">

  <label>رقم البطاقة</label>
  <input type="text" maxlength="16" placeholder="1234 5678 9012 3456">

  <label>تاريخ الانتهاء</label>
  <input type="text" placeholder="MM/YY">

  <label>CVV</label>
  <input type="text" maxlength="3" placeholder="123">

  <label>المبلغ</label>
  <input type="number" placeholder="0.00">

  <label>العملة</label>
  <select>
    <option>شيكل</option>
    <option>دينار</option>
    <option>دولار</option>
  </select>

  <button>دفع</button>
</form>


     </body>
    </html>
    `);
    newWindow.document.close();
}
</script>


<button onclick="openPage3()">
    <img src="image/5.jpg" class="a" title="الخدمات العمرانية والرخص">
</button>

<script>
function openPage3() {
  let screenWidth = window.screen.width;
    let screenHeight = window.screen.height;
    let newWindow = window.open("", "page3",`width=${screenWidth},height=${screenHeight},scrollbars=yes,resizable=yes`);
    newWindow.document.open();
    newWindow.document.write(`
        <html>
        <head>
            <meta charset="UTF-8">
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">
            <style>
                body{
                    background-color: beige;     
                    font-family: "Cairo", sans-serif;
                    direction: rtl;
                    margin: 0;
                }
                h1{
                    text-align: center;
                    color: #003308;
                    text-shadow: 2px 2px 0px #FFFFFF, 5px 4px 0px rgba(0,0,0,0.15);
                }
                    .f {
  width: 350px;
  margin: 40px auto;
  background: #003300; 
  padding: 25px;
  border-radius: 15px;
  color: white;
  font-family: "Cairo", sans-serif;
  box-shadow: 0 0 8px rgba(0,0,0,0.2);
}


.f label {
  display: block;
  margin: 12px 0 5px;
  font-size: 16px;
  font-weight: bold;
}
.f input,
.f select {
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 10px;
  font-size: 15px;
  outline: none;
  background: #ffffff;
  color: #000;
  box-sizing: border-box;
}


.f button {
  width: 100%;
  margin-top: 18px;
  padding: 12px;
  background: #115511;
  border: none;
  border-radius: 12px;
  font-size: 18px;
  font-weight: bold;
  color: white;
  cursor: pointer;
  transition: 0.2s;
}

.f button:hover {
  background: #0d400d;
}

                      h2{
                       text-align: center;
                       font-family:Cairo;
                       color: #003308;
                        text-shadow: 2px 2px 0px #FFFFFF, 5px 4px 0px rgba(0,0,0,0.15);
                    }
                         button.eee{
                                        color:beige;
                                        background:#003308;
                                        cursor: pointer;
                                        border: none;
                                        width: 60px;        
                                        height: 50px;       
                                        font-size: 18px;     
                                         padding: 3px;      
                                         border-radius:8px;
                                         margin-right: 10%;
                                         margin-top: 2%;
                                        }
                                         label.c{
                                         font size:20px;
                                           color:#003308;
                                           }
                                           form.f3{
                                           display: block; 
                                           margin-right:30%;
                                           }
                                         input.tt{
                                         height: 20px;   
                                         width: 250px; 
                                         text-align: center;
                                        margin-right: 1%;
                                         border-radius:8px;
                                         background:white;

                
            </style>
        </head>

        <body>
            <h1>الخدمات العمرانية والرخص</h1>

  <form class="f" action="data.php" method="post">
  <label>الاسم الكامل</label>
  <input type="text" placeholder="أدخل اسمك"  name="name">

  <label>رقم الهوية</label>
  <input type="text" placeholder="أدخل رقم الهوية"  name="nid">

  <label>نوع الترخيص المطلوب</label>
<select id="licenseType" name="type">
    <option value="building">رخصة بناء (منزل)</option>
    <option value="shop">رخصة محل تجاري</option>
    <option value="clinic">رخصة مركز صحي</option>
    <option value="other">تراخيص أخرى</option>
</select>

<label>وصف مختصر للطلب</label>
<textarea placeholder="اكتب تفاصيل الطلب..." rows="4"  name="de"></textarea>

<label>العنوان الكامل</label>
<input type="text" placeholder="أدخل العنوان الكامل" name="loc">

  <label>رقم الهاتف</label>
  <input type="text" placeholder="05X-XXXXXXX" name="phone">

  <button type="submit" name="form4">تقديم الطلب</button>

</form>
<h2>تتبع حالة الطلب عبر رقم الهوية</h2>

<form action="data.php" method="post" class="f3">
  <label class="c">أدخل رقم الهوية:</label>
  <input type="text" name="id" class="tt">
  <button type="submit"class="eee" name="ttt">تتبع</button>
</form>


        </body>
        </html>
    `);
    newWindow.document.close();
}

</script>

</div>
</div> 
 <form id="model" dir="rtl" action="data.php" method="post">
    <h2 class="su">أقتراحات المواطنين💬</h2><br>

    <label>:الاسم كامل</label>
    <input type="text" required name="name"><br>

    <label>رقم الهاتف:</label>
    <input type="text" required name="phone"><br>

    <label>الأقتراح:</label>
    <textarea rows="5" cols="30" required name="message"></textarea><br>

    <button type="submit" class="sub" name="form5">إرسال</button>
</form>

<br><br>

<div class="footer">
  <p>جميع الحقوق محفوظة © 2025 بلدة </p>
</div>
</body>
</html>
