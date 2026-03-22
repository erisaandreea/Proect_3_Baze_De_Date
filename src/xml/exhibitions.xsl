<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns:xlink="http://www.w3.org/1999/xlink">

<xsl:template match="/">
<html>
<head>
    <title>Expoziții Online</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        .exhibition { background: white; padding: 20px; margin: 15px 0; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .exhibition h3 { color: #e38fb9; margin-top: 0; }
        .exhibition p { color: #666; line-height: 1.6; }
        .xlink-button { 
            display: inline-block;
            padding: 10px 20px;
            background-color: #e38fb9;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 10px;
            transition: background-color 0.3s;
        }
        .xlink-button:hover { background-color: #d48cab; }
        .creator { font-style: italic; color: #999; margin-top: 10px; }
    </style>
</head>
<body>

<h1>🎨 Galeria Expoziții Online</h1>
<p>Hyperlink-uri cu XLink către YouTube:</p>

<xsl:for-each select="exhibitions/exhibition">
    <div class="exhibition">
        <h3><xsl:value-of select="titlu"/></h3>
        
        <p><strong>Descriere:</strong> Lucrări curatoriate de artist</p>
        
        <!-- 🔥 XLINK HYPERLINK DIN XML -->
        <a>
            <xsl:attribute name="class">xlink-button</xsl:attribute>
            <xsl:attribute name="href">
                <xsl:value-of select="video_url/@xlink:href"/>
            </xsl:attribute>
            <xsl:attribute name="target">_blank</xsl:attribute>
            <xsl:attribute name="rel">noopener noreferrer</xsl:attribute>
            ▶️ Vizionează pe YouTube
        </a>
        
        <div class="creator">👤 Autor: <xsl:value-of select="creator"/></div>
    </div>
</xsl:for-each>

</body>
</html>
</xsl:template>

</xsl:stylesheet>