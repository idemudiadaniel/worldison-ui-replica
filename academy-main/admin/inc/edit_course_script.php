<link
href="https://cdn.quilljs.com/1.3.6/quill.snow.css"
rel="stylesheet">

<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>

const toolbar=[

[{header:[1,2,3,false]}],

['bold','italic','underline'],

[{list:'ordered'},{list:'bullet'}],

['link','image'],

['clean']

];

const quill=new Quill('#courseDescriptionEditor',{

theme:'snow',

modules:{

toolbar:toolbar

}

});

quill.root.innerHTML=
<?= json_encode(htmlspecialchars_decode($course['description'] ?? '')) ?>;

document
.getElementById('courseForm')
.addEventListener('submit',function(){

document
.getElementById('courseDescription')
.value=
quill.root.innerHTML;

});

function togglePrice(){

const type=document.getElementById('courseType').value;

document.getElementById('priceField').style.display=
type==="paid"
?
"block"
:
"none";

}

togglePrice();

document
.getElementById('courseType')
.addEventListener('change',togglePrice);

document
.getElementById('thumbnailInput')
.addEventListener('change',function(e){

const file=e.target.files[0];

if(!file)return;

const reader=new FileReader();

reader.onload=function(evt){

document
.getElementById('thumbnailPreview')
.src=evt.target.result;

};

reader.readAsDataURL(file);

});

if(typeof lucide!=="undefined"){

lucide.createIcons();

}


document.getElementById('thumbnailInput').addEventListener('change', function () {

    if (this.files.length) {

        document.getElementById('thumbnailPreview').src =
            URL.createObjectURL(this.files[0]);

    }

});

</script>