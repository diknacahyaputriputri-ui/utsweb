<!DOCTYPE html>
<html>
   <head>
      <meta charset="utf-8">
      <script>
      document.addEventListener("DOMContentLoaded", () => {
    let flowerCount = 0;
  
    const flowers = document.querySelectorAll('img[id^="img"]');
    const basket = document.getElementById("basket");
    const basketStatus = document.getElementById("basketstat");
    const textParagraph = document.getElementById("text1");
    const pageBody = document.getElementById("bd");
    const heading = document.querySelector("h1");
  
    // === Tambahkan bunga ke keranjang ===
    flowers.forEach(flower => {
      flower.addEventListener("click", () => {
        const newFlower = flower.cloneNode(true);
        newFlower.style.width = "120px";
        newFlower.style.margin = "6px";
        newFlower.style.cursor = "pointer";
  
        // klik di keranjang = hapus bunga
        newFlower.addEventListener("click", () => {
          basket.removeChild(newFlower);
          flowerCount--;
          updateBasketText();
        });
  
        basket.appendChild(newFlower);
        flowerCount++;
        updateBasketText();
      });
    });
  
    // === Fungsi update teks jumlah bunga ===
    function updateBasketText() {
      basketStatus.textContent = `The flower basket currently contains ${flowerCount} flowers.`;
    }
  
    // === Fungsi popup color picker umum ===
    function showColorPopup(title, applyColor) {
      const overlay = document.createElement("div");
      Object.assign(overlay.style, {
        position: "fixed",
        top: 0,
        left: 0,
        width: "100vw",
        height: "100vh",
        backgroundColor: "rgba(0,0,0,0.5)",
        display: "flex",
        alignItems: "center",
        justifyContent: "center",
        zIndex: "999",
      });
  
      const popup = document.createElement("div");
      Object.assign(popup.style, {
        background: "#fff",
        padding: "20px",
        borderRadius: "10px",
        boxShadow: "0 4px 10px rgba(0,0,0,0.3)",
        textAlign: "center",
        animation: "fadeIn 0.3s ease",
      });
  
      popup.innerHTML = `
        <h3 style="margin-bottom:10px;">${title}</h3>
        <input type="color" id="colorPicker" style="width:120px;height:50px;cursor:pointer;">
        <div style="margin-top:15px;">
          <button id="okBtn" style="padding:6px 12px;margin-right:5px;background:#007bff;color:white;border:none;border-radius:5px;cursor:pointer;">OK</button>
          <button id="cancelBtn" style="padding:6px 12px;background:#ccc;border:none;border-radius:5px;cursor:pointer;">Cancel</button>
        </div>
      `;
  
      overlay.appendChild(popup);
      document.body.appendChild(overlay);
  
      const picker = popup.querySelector("#colorPicker");
      popup.querySelector("#okBtn").onclick = () => {
        applyColor(picker.value);
        overlay.remove();
      };
      popup.querySelector("#cancelBtn").onclick = () => overlay.remove();
    }
  
    // === Tombol ubah warna teks paragraf ===
    document.getElementById("chtext").addEventListener("click", () => {
      showColorPopup("Pilih warna untuk teks paragraf:", color => {
        textParagraph.style.color = color;
      });
    });
  
    // === Tombol ubah warna background halaman ===
    document.getElementById("bccol").addEventListener("click", () => {
      showColorPopup("Pilih warna untuk background:", color => {
        pageBody.style.backgroundColor = color;
      });
    });
  
    // === Klik judul untuk ubah warna ===
    heading.addEventListener("click", () => {
      showColorPopup("Pilih warna untuk judul:", color => {
        heading.style.color = color;
      });
    });
  
    // === Klik teks keranjang untuk ubah warna ===
    basketStatus.addEventListener("click", () => {
      showColorPopup("Pilih warna untuk teks keranjang:", color => {
        basketStatus.style.color = color;
      });
    });
  });        
      </script>
   </head>

   <body id="bd">
      <h1>Soal Essay: Document Object Model</h1>
      <div> 
         <img id="img1" src="thumbnails\flo1.jpg"></img>
         <img id="img2" src="thumbnails\flo2.jpg"></img>
         <img id="img3" src="thumbnails\flo3.jpg"></img>
      </div>

      <div>
         <p id="text1">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
      </div>

      <form action="#">
         <input type="button" id="chtext" value="Change Text Color"></input> 
         <input type="button" id="bccol" value="Change Background Color"></input> 
      </form>

      <div id="basket" style="border-style:solid">
         <p id="basketstat">The flower basket currently contains 0 flowers.</p>
      </div>
   </body>
</html>