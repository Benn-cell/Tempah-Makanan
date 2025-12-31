<!--fungsi mengubah saiz tulisan bagi kepelbagaian pelanggan--> 
<script>
    function ubahsaiz(gandaan) {
        //mendapatkan saiz semasa tulisan pada jadual
        var saiz = document.gatElementById("saiz");
        var saiz_semasa = saiz.style.fontsize || 1;
        
        if (gandaan==2) {
            saiz.style.fontsize = "1em"
        } else {
            saiz.style.fontsize = (parseFloat(saiz_semasa) + (gandaan * 0.2)) + "em";
        }
    }
    </script>
     <!--kod untuk butang mengubah saiz tulisan-->
     |ubah saiz tulisan |
     <input name = 'rb' type='button'  value='reset'  onclick="ubahsaiz(2)"  />
     <input name = 'r' type='button'  value='&nsbp; + &nsbp;'  onclick="ubahsaiz(1)"  />
     <input name = 'rk' type='button'  value='&nsbp; - &nsbp;'  onclick="ubahsaiz(-1)"  />
     |
     <button onclick = "window.print()">Cetak</button>