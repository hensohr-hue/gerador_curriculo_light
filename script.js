$(document).ready(function(){
  $("#addFormacao").click(function(){
    $("#formacoes").append('<input type="text" name="formacao[]" placeholder="Curso / Instituição">');
  });
  $("#addExperiencia").click(function(){
    $("#experiencias").append('<input type="text" name="experiencia[]" placeholder="Empresa / Cargo / Período">');
  });
  $("#addHabilidade").click(function(){
    $("#habilidades").append('<input type="text" name="habilidade[]" placeholder="Ex: Trabalho em equipe, PHP, CSS">');
  });
});