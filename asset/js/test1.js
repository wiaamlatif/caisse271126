

const data = Buffer.concat([
    Buffer.from("Hello\n"),
    feedLines(1),
    Buffer.from("Next line")
]);


function printTicket2(idTicket){

  var xhr = new XMLHttpRequest();
  
  xhr.open('GET','../front/loadDataTicket.php?idTicket='+idTicket,true);

  xhr.onload = function() {

    if(xhr.status==200){

      var  data =  JSON.parse(this.response);

      // console.log(data);

      // The object data1 is the last element of the array data
      var data1 = data.slice(-1);

     // console.log(data1);

      var   idVendeur = data1[0].idVendeur;
      var nameVendeur = data1[0].nameVendeur;
      var totalTicket = data1[0].totalTicket;
      var nrTicket    = data1[0].nrTicket;

      document.getElementById('showHeadTicket').innerHTML="";
                               
      var headTicket=`
                      <div class="lh-1">
                        <span class="fst-italic fw-bold fs-4">CAFE LA PASSERELLE</span>
                        <br>
                        <span class="fw-semibold fs-6">En face clinique Badr - Bourgogne</span>
                        <br>
                        <span class="fw-semibold fs-6">Casablanca</span>
                        <br>
                        <span class="fw-semibold fs-6">Tel: 05.29.53.91.82</span>
                        <br>
                        <span>───────────</span>
                        <br>
                        <span class="text text-nowrap fs-6 fw-semibold">Vendeur:<span class="text text-nowrap fs-6 fw-semibold"> `+idVendeur+`</span> <span class="text text-nowrap fs-6 fw-semibold">─</span><span class="text text-nowrap fs-6 fw-semibold"> `+nameVendeur+`</span></span>
                        <br>
                        <span>───────────</span>                        
                      </div>
                      `;

      document.getElementById('showHeadTicket').innerHTML+=headTicket;

      //============( Detail ticket )================================

      document.getElementById('showDetailTicket').innerHTML="";   
              
      var data = data.slice(0,-1);
      
      if (data.length > 0) {
                    
        data.forEach(element => {
                  
          var nameProduct=element.name_product
          var quantity = element.quantity
          var price = element.price
          var totalItem = element.totalItem   
                    
          var datailTicket=`
                            <tr class="text justify-content-start w-100">
                                
                                <td class="text text-end  fs-6 p-2"><span style="font-size:14px;">`+parseInt(quantity).toFixed(0)+`</span><span style="font-size:12px;">X</span><span style="font-size:12px;">`+parseInt(price).toFixed(2)+`</span></td>

                                <td class="text text-start fs-6 p-2"><span style="font-size:14px;">`+nameProduct+`</span></td>

                                <td class="text text-start fs-6 p-2"><span style="font-size:14px;">`+totalItem.toFixed(2)+`</span></td>
                            </tr>
                            `; 

                                
         document.getElementById('showDetailTicket').innerHTML+=datailTicket; 
          
        });//forEach          

        } //if (data.length > 0) {

        //===(Find name of current day => jour)

        const today = new Date();
        const NameDay=["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"];              
        const NameMois=["Janvier","Fevrier","Mars","Avril","Mai","Juin","Juillet","Aout","Septembre","Octobre","Novembre","Decembre"];
        var  day = today.getDay();
        var mois = today.getMonth();      
        var jour = NameDay[day]+" "+today.getDate()+" "+NameMois[mois];
        var h = today.getHours();
        var m = today.getMinutes();
        h = checkTime(h);
        m = checkTime(m);
  
        
        var footTicket = `                          
                            <span>───────────</span>    
                          <br>
                            <span class="fw-bold fs-5" >TOTAL <span>`+totalTicket.toFixed(2)+`</span></span>
                          <br>
                            <span class="text text-nowrap fs-6 fw-semibold">`+jour+`<span class="text text-nowrap fs-6 fw-semibold">-</span> <span class="text text-nowrap fs-6 fw-semibold">`+h+`</span><span class="text text-nowrap fs-6 fw-semibold">:</span><span class="text text-nowrap fs-6 fw-semibold">`+m+`</span></span>
                          <br>
                            <span class="text text-nowrap fw-semibold fs-6">Ticket</span><span> : </span><span>`+nrTicket+`</span>
                          <br>
                            <span class="text text-nowrap fs-6 fw-semibold">Code WIFI</span><span> : </span><span class="text text-nowrap fs-6 fw-semibold">20252030</span>
                         `;

        document.getElementById('showFootTicket').innerHTML=footTicket;  


       // console.log(today.getMonth())
                    
    }//status==200
  
  }//xhr.onload 

  xhr.send();

  setTimeout(() => {window.print(); return false;},30);

}//printTicket

