class Chart1 extends AbstractMap{
	constructor(info,csv,chart){
		super(info,csv,chart,"Focos",'Año');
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
		return {hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical']}, pointSize: 6, chartArea: {left: 90, right: 30, top: 60, bottom: 50}};
	}
	getType(div){ return new google.visualization.LineChart(div); }
}

class Chart4 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical']}, pointSize: 6, chartArea: {left: 90, right: 30, top: 60, bottom: 50}};
	}
	getType(div){ return new google.visualization.LineChart(div); }
}

class Display extends AbstractDisplay{
	constructor(){ super(['corechart','table'],[Chart1,Chart2,Chart3,Chart4]); }
}
