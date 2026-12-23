class Chart1 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical'], minValue: 0}, chartArea: {left: 90, right: 30, top: 60, bottom: 50}};
	}
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart2 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {hAxis: {title: info['horizontal'], format: Patterns.year}, vAxis: {title: info['vertical'], minValue: 0}, chartArea: {left: 90, right: 30, top: 60, bottom: 50}};
	}
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Display extends AbstractDisplay{
	constructor(){ super(['corechart','table'],[Chart1,Chart2]); }
}
