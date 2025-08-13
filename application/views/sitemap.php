<?php 
header('Content-type: application/xml; charset="ISO-8859-1"',true);  
?>
<urlset xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd http://www.google.com/schemas/sitemap-image/1.1 http://www.google.com/schemas/sitemap-image/1.1/sitemap-image.xsd" xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
 
     <?php
		$berita = $this->model_utama->view('berita');
		foreach ($berita->result_array() as $be) {
	?>
	<url>
		<loc><?php echo"".base_url()."berita/$be[judul_seo]"; ?></loc>
		<lastmod><?php echo"$be[tanggal] $be[jam] ";?></lastmod>
		<image:image>
			<image:loc><?php echo"".base_url()."asset/foto_berita/$be[gambar]"; ?></image:loc>
			<image:title><![CDATA[<?php echo"$be[judul]"; ?>]]></image:title>
		</image:image>
		
	</url>
  <?php } ?>

    <?php
		$halaman = $this->model_utama->view('halamanstatis');
		foreach ($halaman->result_array() as $he) {
	?>
	<url>
		<loc><?php echo"".base_url()."halaman/$he[judul_seo]"; ?></loc>
		<lastmod><?php echo"$he[tgl_posting] $he[jam] ";?></lastmod>
		<image:image>
			<image:loc><?php echo"".base_url()."asset/foto_statis/$he[gambar]"; ?></image:loc>
			<image:title><![CDATA[<?php echo"$he[judul]"; ?>]]></image:title>
		</image:image>
		
	</url>
  <?php } ?>


  <?php
		$agenda = $this->model_utama->view('agenda');
		foreach ($agenda->result_array() as $ae) {
	?>
	<url>
		<loc><?php echo"".base_url()."agenda/$ae[tema_seo]"; ?></loc>
		<lastmod><?php echo"$ae[tgl_posting]";?></lastmod>
		<image:image>
			<image:loc><?php echo"".base_url()."asset/foto_agenda/$ae[gambar]"; ?></image:loc>
			<image:title><![CDATA[<?php echo"$ae[tema]"; ?>]]></image:title>
		</image:image>
		
	</url>
  <?php } ?>


  <?php
		$service = $this->model_utama->view('service');
		foreach ($service->result_array() as $se) {
	?>
	<url>
		<loc><?php echo"".base_url()."servis/$se[seo_judul]"; ?></loc>
		<lastmod><?php echo date('d-m-Y  h:i:s');?></lastmod>
		<image:image>
			<image:loc><?php echo"".base_url()."asset/service/$se[gambar]"; ?></image:loc>
			<image:title><![CDATA[<?php echo"$se[judul]"; ?>]]></image:title>
		</image:image>
		
	</url>
  <?php } ?>

    <?php
		$project = $this->model_utama->view('project');
		foreach ($project->result_array() as $pe) {
	?>
	<url>
		<loc><?php echo"".base_url()."project/$pe[seo_judul]"; ?></loc>
		<lastmod><?php echo date('d-m-Y  h:i:s');?></lastmod>
		<image:image>
			<image:loc><?php echo"".base_url()."asset/project/$pe[gambar]"; ?></image:loc>
			<image:title><![CDATA[<?php echo"$pe[judul]"; ?>]]></image:title>
		</image:image>
		
	</url>
  <?php } ?>



</urlset>
 

