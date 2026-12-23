class Chart1 extends AbstractChart{
	format(){
		if(this._data.getColumnType(0)=='number'){
			new google.visualization.NumberFormat({pattern: Patterns.year}).format(this._data, 0);
		}
	}
	getOptions(info){
		return {hAxis: {title: info['vertical'], minValue: 0}, chartArea: {left: 260, right: 30, top: 50, bottom: 50}};
	}
	getType(div){ return new google.visualization.BarChart(div); }
}

class Display extends AbstractDisplay{
	constructor(){ super(['corechart','table'],[Chart1]); }
}
