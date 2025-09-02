<?xml version="1.0" encoding="UTF-8"?>
<xsl:stylesheet version="1.0" xmlns:xsl="http://www.w3.org/1999/XSL/Transform">
  <xsl:template match="/">
    <html>
    <body>
      <h2>Películas más solicitadas</h2>
      <table border="1">
        <tr>
          <th>Código</th>
          <th>Nombre</th>
          <th>Veces Alquilada</th>
          <th>Total Generado</th>
        </tr>
        <xsl:for-each select="films/film">
        <tr>
          <td><xsl:value-of select="codigo"/></td>
          <td><xsl:value-of select="nombre"/></td>
          <td><xsl:value-of select="veces_alquilada"/></td>
          <td><xsl:value-of select="total_generado"/></td>
        </tr>
        </xsl:for-each>
        <tr>
          <td colspan="3">Gran Total</td>
          <td><xsl:value-of select="films/gran_total"/></td>
        </tr>
      </table>
    </body>
    </html>
  </xsl:template>
</xsl:stylesheet>