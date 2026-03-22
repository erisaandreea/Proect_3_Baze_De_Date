<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet version="1.0"
    xmlns:xsl="http://www.w3.org/1999/XSL/Transform"
    xmlns:xlink="http://www.w3.org/1999/xlink">

<xsl:template match="/">

<html>
<head>
    <title>Utilizatori</title>
</head>
<body>

<h2>Lista Utilizatori</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nume</th>
        <th>Email</th>
        <th>Rol</th>
        <th>Profil</th>
    </tr>

    <xsl:for-each select="users/user">
        <tr>
            <td><xsl:value-of select="id"/></td>
            <td><xsl:value-of select="nume"/></td>
            <td><xsl:value-of select="email"/></td>
            <td><xsl:value-of select="rol"/></td>
            <td>
                <a>
                    <xsl:attribute name="href">
                        <xsl:value-of select="profil/@xlink:href"/>
                    </xsl:attribute>
                    Vezi profil
                </a>
            </td>
        </tr>
    </xsl:for-each>

</table>

<h3>Formula matematică</h3>
<div>
    <xsl:copy-of select="users/formula/*"/>
</div>

<h3>Desen SVG</h3>
<div>
    <xsl:copy-of select="users/desen/*"/>
</div>

</body>
</html>

</xsl:template>
</xsl:stylesheet>