class Chart1 extends AbstractMap{
	constructor(info,csv,chart){
		super(info,csv,chart,"Solicitudes",'Año');
	}
}

class Chart2 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {width: '100%', height: '430px'};
	}
	getType(div){ return new google.visualization.Table(div); }
}

class Chart3 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {width: '100%', height: '430px'};
	}
	getType(div){ return new google.visualization.Table(div); }
}

class Display extends AbstractDisplay{
	constructor(){ super(['corechart','table'],[Chart1,Chart2,Chart3]); }
}
