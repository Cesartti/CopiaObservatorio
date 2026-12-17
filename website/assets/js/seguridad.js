class CustomColors extends AbstractColors{
	static main='#2b3a55';
	static mid='#4b5d7e';
	static light='#e8ecf3';
	static opposite='#c2410c';
	static midOpposite=super.midAmbi;
	static hardOpposite=super.mainAmbi;
	static palette=[
		'#2b3a55',  // azul pizarra principal del observatorio
		'#f97316',  // naranja acento
		'#0f766e',  // verde azulado
		'#b91c1c',  // rojo
		'#4b5d7e',  // pizarra media
		'#c2410c',  // naranja oscuro
		'#7c3aed',  // violeta
		'#0369a1',  // azul
		'#ca8a04',  // ámbar
		super.midGray,
		super.cyan];
}
