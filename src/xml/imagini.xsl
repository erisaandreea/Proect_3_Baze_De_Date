<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet version="1.0"
xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
xmlns:xlink="http://www.w3.org/1999/xlink">

<xsl:template match="/">

<html>
<body>

<h2>Galerie XML</h2>

<xsl:for-each select="imagini/imagine">
  <div style="margin-bottom:20px;">
    
    <h3><xsl:value-of select="titlu"/></h3>
    
    <img>
      <xsl:attribute name="src">
        uploads/gallery/<xsl:value-of select="fisier"/>
      </xsl:attribute>
      <xsl:attribute name="width">200</xsl:attribute>
    </img>

    <p><xsl:value-of select="descriere"/></p>

    <!-- XLink implementat in XSL -->
    <a>
      <xsl:attribute name="href">
        <xsl:value-of select="link/@xlink:href"/>
      </xsl:attribute>
      Vezi mai mult
    </a>

  </div>
</xsl:for-each>

</body>
</html>

</xsl:template>
</xsl:stylesheet>