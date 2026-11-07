<dialog class="broadcast-dialog" id="tv-dialog" aria-labelledby="tv-dialog-title">
  <div class="dialog-top"><div><p class="eyebrow">TRANSMISSÃO</p><h2 id="tv-dialog-title">Fonte TV</h2></div><button type="button" data-close-tv aria-label="Fechar transmissão">✕</button></div>
  <div id="tv-dialog-dock"></div>
  <p class="dialog-help">O som da rádio é pausado ao abrir a TV. Pressione Esc para fechar.</p>
</dialog>
<dialog class="program-dialog" id="program-dialog" aria-labelledby="program-dialog-title">
  <button class="program-dialog-close" type="button" data-close-program aria-label="Fechar detalhes do programa">✕</button>
  <p class="eyebrow">PROGRAMAÇÃO FONTE TV</p><h2 id="program-dialog-title"></h2><span class="program-dialog-line" aria-hidden="true"></span><p>Programa listado no catálogo oficial da emissora.</p><dl><dt>Sinopse</dt><dd>A descrição oficial será disponibilizada pela Fonte TV.</dd><dt>Apresentação e horários</dt><dd>Aguardando a grade e as informações atualizadas da emissora.</dd></dl><a class="text-link" href="<?= e(page_url('tv','programas')) ?>">Conhecer a Fonte TV <span aria-hidden="true">↗</span></a>
</dialog>
